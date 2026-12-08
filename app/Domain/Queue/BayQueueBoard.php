<?php

namespace App\Domain\Queue;

use App\Interfaces\QueueDisplayInterface;
use App\Models\WashTransaction;
use App\Traits\HasAuditLog;

class BayQueueBoard implements QueueDisplayInterface
{
    use HasAuditLog;

    private int $totalBays;

    public function __construct(int $totalBays = 4)
    {
        $this->totalBays = $totalBays;
    }

    public function getActiveQueues(): array
    {
        return WashTransaction::with(['vehicleType', 'servicePackage', 'staff'])
            ->whereIn('status', ['waiting', 'washing', 'finishing'])
            ->orderBy('bay_number')
            ->orderBy('created_at')
            ->get()
            ->toArray();
    }

    public function getBayAvailability(): array
    {
        $bays = [];
        for ($i = 1; $i <= $this->totalBays; $i++) {
            $active = WashTransaction::with(['vehicleType', 'servicePackage', 'staff'])
                ->where('bay_number', $i)
                ->whereIn('status', ['waiting', 'washing', 'finishing'])
                ->first();

            $bays[$i] = [
                'bay_number' => $i,
                'is_occupied' => (bool) $active,
                'transaction' => $active,
            ];
        }
        return $bays;
    }

    public function renderQueueTicket(int $transactionId): array
    {
        $trx = WashTransaction::with(['vehicleType', 'servicePackage', 'staff', 'membership'])
            ->findOrFail($transactionId);

        return [
            'queue_code' => $trx->queue_code,
            'bay' => 'Bay #' . $trx->bay_number,
            'plate_number' => $trx->plate_number,
            'customer' => $trx->customer_name,
            'package' => $trx->servicePackage->name,
            'staff' => $trx->staff->name,
            'status' => strtoupper($trx->status),
            'total_formatted' => $this->formatRupiah((float) $trx->total_price),
            'estimated_minutes' => $trx->estimated_minutes . ' Menit',
        ];
    }
}