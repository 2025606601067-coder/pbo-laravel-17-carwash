<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Entities\BayQueueTicket;
use App\Domain\Policies\MembershipDiscountPolicy;
use App\Exceptions\BayUnavailableException;
use App\Exceptions\InvalidWashServiceException;
use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\VehicleType;
use App\Models\WashBay;
use App\Models\WashOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QueueManagementService
{
    /**
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_TRANSITIONS = [
        'waiting' => ['in_progress', 'cancelled'],
        'in_progress' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    /**
     * Simulasi kalkulasi biaya & durasi menggunakan Polimorfisme PBO sebelum transaksi disimpan.
     *
     * @return array<string, mixed>
     */
    public function previewCalculation(
        int $vehicleTypeId,
        int $servicePackageId,
        ?int $membershipId = null
    ): array {
        $vehicle = VehicleType::findOrFail($vehicleTypeId);
        $package = ServicePackage::findOrFail($servicePackageId);

        if (!$package->is_active) {
            throw new InvalidWashServiceException("Paket layanan '{$package->name}' sedang tidak aktif.");
        }

        $membership = $membershipId ? Membership::find($membershipId) : null;
        if ($membership !== null && $membership->isExpired()) {
            $membership = null;
        }

        $washService = WashServiceFactory::make($package, $vehicle);
        $subtotal = $washService->calculateTotalCost();
        $discount = MembershipDiscountPolicy::calculateDiscountAmount($subtotal, $membership);
        $total = max(0.0, $subtotal - $discount);
        $minutes = $washService->estimateDurationMinutes();

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_price' => $total,
            'estimated_minutes' => $minutes,
            'formatted_subtotal' => $washService->formatRupiah($subtotal),
            'formatted_discount' => $washService->formatRupiah($discount),
            'formatted_total' => $washService->formatRupiah($total),
            'formatted_duration' => $washService->formatDuration($minutes),
            'protocol' => $washService->getProcessProtocol(),
        ];
    }

    /**
     * Membuat tiket antrean baru dengan proteksi concurrency & Custom Exception.
     *
     * @param array<string, mixed> $payload
     */
    public function enqueueVehicle(array $payload): WashOrder
    {
        return DB::transaction(function () use ($payload): WashOrder {
            $bay = WashBay::lockForUpdate()->findOrFail((int) $payload['wash_bay_id']);

            if ($bay->status !== 'available') {
                throw new BayUnavailableException($bay->bay_code, $bay->status);
            }

            $hasActiveOrderOnBay = WashOrder::where('wash_bay_id', $bay->id)
                ->whereIn('status', ['waiting', 'in_progress'])
                ->exists();

            if ($hasActiveOrderOnBay) {
                throw new BayUnavailableException($bay->bay_code, 'masih memiliki antrean aktif');
            }

            $plateNumber = $this->normalizePlate((string) $payload['plate_number']);

            $hasActiveOrderForPlate = WashOrder::where('plate_number', $plateNumber)
                ->whereIn('status', ['waiting', 'in_progress'])
                ->exists();

            if ($hasActiveOrderForPlate) {
                throw new InvalidWashServiceException(
                    "Kendaraan dengan plat nomor {$plateNumber} masih memiliki tiket antrean aktif."
                );
            }

            $vehicle = VehicleType::findOrFail((int) $payload['vehicle_type_id']);
            $package = ServicePackage::findOrFail((int) $payload['service_package_id']);

            if (!$package->is_active) {
                throw new InvalidWashServiceException(
                    "Paket layanan '{$package->name}' sedang tidak aktif dan tidak dapat dipilih."
                );
            }

            if ($package->category === 'ceramic_coating' && $bay->bay_type !== 'detailing') {
                throw new InvalidWashServiceException(
                    "Paket Ceramic Coating harus dialokasikan ke Ruang Poles & Coating (tipe detailing), bukan {$bay->bay_code}."
                );
            }

            $membership = $this->resolveMembership($payload, $plateNumber);

            $washService = WashServiceFactory::make($package, $vehicle);
            $subtotal = $washService->calculateTotalCost();
            $discount = MembershipDiscountPolicy::calculateDiscountAmount($subtotal, $membership);
            $total = max(0.0, $subtotal - $discount);
            $estimatedMinutes = $washService->estimateDurationMinutes();

            do {
                $queueNumber = 'HS-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
            } while (WashOrder::where('queue_number', $queueNumber)->exists());

            $order = WashOrder::create([
                'queue_number' => $queueNumber,
                'plate_number' => $plateNumber,
                'customer_name' => $membership?->customer_name ?? trim((string) $payload['customer_name']),
                'vehicle_type_id' => $vehicle->id,
                'service_package_id' => $package->id,
                'wash_bay_id' => $bay->id,
                'membership_id' => $membership?->id,
                'staff_id' => (int) $payload['staff_id'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_price' => $total,
                'estimated_minutes' => $estimatedMinutes,
                'status' => 'waiting',
                'notes' => trim((string) ($payload['notes'] ?? '')) ?: null,
            ]);

            $bay->update(['status' => 'occupied']);

            return $order->fresh(['vehicleType', 'servicePackage', 'washBay', 'membership', 'staff']);
        });
    }

    /**
     * Transisi status pengerjaan antrean dengan state machine & pembebasan bay aman.
     */
    public function transitionStatus(WashOrder $order, string $newStatus): WashOrder
    {
        return DB::transaction(function () use ($order, $newStatus): WashOrder {
            $lockedOrder = WashOrder::lockForUpdate()->findOrFail($order->id);
            $currentStatus = $lockedOrder->status;

            if (!array_key_exists($currentStatus, self::ALLOWED_TRANSITIONS)) {
                throw new InvalidWashServiceException(
                    "Status tiket saat ini ('{$currentStatus}') tidak dikenali."
                );
            }

            if ($currentStatus === $newStatus) {
                throw new InvalidWashServiceException(
                    "Tiket {$lockedOrder->queue_number} sudah berada pada status '{$newStatus}'."
                );
            }

            if (!in_array($newStatus, self::ALLOWED_TRANSITIONS[$currentStatus], true)) {
                throw new InvalidWashServiceException(
                    "Transisi status dari '{$currentStatus}' ke '{$newStatus}' tidak diizinkan untuk tiket {$lockedOrder->queue_number}."
                );
            }

            $updates = ['status' => $newStatus];

            if ($newStatus === 'in_progress' && $lockedOrder->started_at === null) {
                $updates['started_at'] = now();
            }

            if (in_array($newStatus, ['completed', 'cancelled'], true)) {
                $updates['completed_at'] = now();

                $lockedBay = WashBay::lockForUpdate()->findOrFail($lockedOrder->wash_bay_id);
                $hasOtherActiveOrder = WashOrder::where('wash_bay_id', $lockedBay->id)
                    ->where('id', '!=', $lockedOrder->id)
                    ->whereIn('status', ['waiting', 'in_progress'])
                    ->exists();

                if (!$hasOtherActiveOrder && $lockedBay->status === 'occupied') {
                    $lockedBay->update(['status' => 'available']);
                }

                if ($newStatus === 'completed' && $lockedOrder->membership_id !== null) {
                    Membership::where('id', $lockedOrder->membership_id)->increment('total_visits');
                }
            }

            $lockedOrder->update($updates);

            return $lockedOrder->fresh(['vehicleType', 'servicePackage', 'washBay', 'membership', 'staff']);
        });
    }

    /**
     * Mengambil daftar Live Queue Board yang diurutkan berdasarkan bobot prioritas member (FIFO per tier).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getLiveQueueBoard(): Collection
    {
        /** @var \Illuminate\Database\Eloquent\Collection<int, WashOrder> $activeOrders */
        $activeOrders = WashOrder::with(['vehicleType', 'servicePackage', 'washBay', 'membership', 'staff'])
            ->whereIn('status', ['waiting', 'in_progress'])
            ->orderBy('created_at')
            ->get();

        return $activeOrders
            ->map(fn(WashOrder $order): BayQueueTicket => new BayQueueTicket($order))
            ->sortByDesc(fn(BayQueueTicket $ticket): int => $ticket->getPriorityWeight())
            ->map(fn(BayQueueTicket $ticket): array => $ticket->toDisplayCard())
            ->values();
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function resolveMembership(array $payload, string $plateNumber): ?Membership
    {
        if (!empty($payload['membership_id'])) {
            $candidate = Membership::findOrFail((int) $payload['membership_id']);

            if ($candidate->isExpired()) {
                throw new InvalidWashServiceException(
                    "Keanggotaan member {$candidate->customer_name} ({$candidate->member_code}) sudah kedaluwarsa. Pilih Pelanggan Reguler atau perpanjang masa berlaku terlebih dahulu."
                );
            }

            if ($this->normalizePlate($candidate->plate_number) !== $plateNumber) {
                throw new InvalidWashServiceException(
                    "Data member {$candidate->member_code} terdaftar untuk plat {$candidate->plate_number}, tidak sesuai dengan plat {$plateNumber}."
                );
            }

            return $candidate;
        }

        $candidate = Membership::where('plate_number', $plateNumber)->first();

        return ($candidate !== null && !$candidate->isExpired()) ? $candidate : null;
    }

    private function normalizePlate(string $plate): string
    {
        return strtoupper((string) preg_replace('/\s+/', ' ', trim($plate)));
    }
}
