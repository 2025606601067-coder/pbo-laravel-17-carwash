<?php

namespace App\Services;

use App\Domain\Pricing\MembershipDiscountCalculator;
use App\Domain\Queue\BayQueueBoard;
use App\Domain\Services\CeramicCoating;
use App\Domain\Services\ExpressWash;
use App\Domain\Services\WashService;
use App\Exceptions\CarWashBusinessException;
use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\Staff;
use App\Models\VehicleType;
use App\Models\WashTransaction;
use App\Traits\HasAuditLog;
use Illuminate\Support\Facades\DB;

class CarWashManagerService
{
    use HasAuditLog;

    private MembershipDiscountCalculator $discountCalculator;
    private BayQueueBoard $queueBoard;
    private array $sessionOperations = [];

    public function __construct(
        MembershipDiscountCalculator $discountCalculator,
        BayQueueBoard $queueBoard
    ) {
        $this->discountCalculator = $discountCalculator;
        $this->queueBoard = $queueBoard;
    }

    public function __destruct()
    {
        if (!empty($this->sessionOperations)) {
            $this->recordAudit('Service session completed', [
                'operations_count' => count($this->sessionOperations),
            ]);
        }
    }

    public function createTransaction(array $data, int $userId): WashTransaction
    {
        return DB::transaction(function () use ($data, $userId) {
            $bayOccupied = WashTransaction::where('bay_number', $data['bay_number'])
                ->whereIn('status', ['waiting', 'washing', 'finishing'])
                ->exists();

            if ($bayOccupied) {
                throw new CarWashBusinessException(
                    "Bay #{$data['bay_number']} sedang digunakan kendaraan lain. Pilih Bay yang tersedia.",
                    'BAY_OCCUPIED'
                );
            }

            $staff = Staff::findOrFail($data['staff_id']);
            if ($staff->status !== 'available') {
                throw new CarWashBusinessException(
                    "Petugas {$staff->name} sedang bertugas atau libur.",
                    'STAFF_UNAVAILABLE'
                );
            }

            $vehicleType = VehicleType::findOrFail($data['vehicle_type_id']);
            $package = ServicePackage::findOrFail($data['service_package_id']);

            $washObject = $this->instantiateWashService($package, $vehicleType, $data);

            $subtotal = $washObject->calculateTotalCost();
            $estimatedMinutes = $washObject->estimateDurationMinutes();

            $membership = null;
            if (!empty($data['member_code'])) {
                $membership = Membership::where('member_code', strtoupper(trim($data['member_code'])))->first();
                if (!$membership) {
                    throw new CarWashBusinessException('Kode membership tidak ditemukan.', 'MEMBER_NOT_FOUND');
                }
            }

            $discount = $this->discountCalculator->calculateDiscount($subtotal, $membership?->tier);
            $afterDiscount = max(0, $subtotal - $discount);
            $tax = round($afterDiscount * WashService::$taxRate, 2);
            $totalPrice = round($afterDiscount + $tax, 2);

            $transaction = WashTransaction::create([
                'queue_code' => WashService::generateQueueCode((int) $data['bay_number']),
                'user_id' => $userId,
                'vehicle_type_id' => $vehicleType->id,
                'service_package_id' => $package->id,
                'staff_id' => $staff->id,
                'membership_id' => $membership?->id,
                'customer_name' => $membership ? $membership->customer_name : $data['customer_name'],
                'plate_number' => $washObject->getPlateNumber(),
                'bay_number' => $data['bay_number'],
                'coating_layers' => $data['coating_layers'] ?? 1,
                'include_vacuum' => !empty($data['include_vacuum']),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_price' => $totalPrice,
                'estimated_minutes' => $estimatedMinutes,
                'status' => 'washing',
            ]);

            $staff->update(['status' => 'busy']);

            if ($membership) {
                $membership->increment('wash_count');
            }

            $this->sessionOperations[] = $transaction->queue_code;
            $this->recordAudit('Transaction Created', ['queue_code' => $transaction->queue_code]);

            return $transaction;
        });
    }

    public function updateTransactionStatus(WashTransaction $transaction, string $newStatus): WashTransaction
    {
        $transaction->update(['status' => $newStatus]);

        if ($newStatus === 'completed') {
            $transaction->staff->update(['status' => 'available']);
        }

        $this->sessionOperations[] = "STATUS:{$transaction->queue_code}:{$newStatus}";
        return $transaction;
    }

    public function getBayStatus(): array
    {
        return $this->queueBoard->getBayAvailability();
    }

    private function instantiateWashService(ServicePackage $package, VehicleType $vehicle, array $data): WashService
    {
        if ($package->category === 'ceramic_coating') {
            return new CeramicCoating(
                $package->name,
                (float) $package->base_price,
                (float) $vehicle->price_multiplier,
                (int) $package->base_duration_minutes,
                $data['plate_number'],
                (int) ($data['coating_layers'] ?? 1)
            );
        }

        return new ExpressWash(
            $package->name,
            (float) $package->base_price,
            (float) $vehicle->price_multiplier,
            (int) $package->base_duration_minutes,
            $data['plate_number'],
            !empty($data['include_vacuum'])
        );
    }
}