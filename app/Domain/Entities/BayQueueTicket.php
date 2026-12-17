<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Interfaces\QueueDisplayInterface;
use App\Models\WashOrder;
use App\Traits\HasRupiahFormatter;

class BayQueueTicket implements QueueDisplayInterface
{
    use HasRupiahFormatter;

    private WashOrder $order;

    public function __construct(WashOrder $order)
    {
        $this->order = $order;
    }

    public function getStatusLabel(): string
    {
        return match ($this->order->status) {
            'waiting' => 'Menunggu di Antrean',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai & Siap Diambil',
            'cancelled' => 'Dibatalkan',
            default => 'Tidak Diketahui',
        };
    }

    public function getPriorityWeight(): int
    {
        if (!$this->order->membership || $this->order->membership->isExpired()) {
            return 1;
        }

        return match (strtolower($this->order->membership->tier)) {
            'platinum' => 4,
            'gold' => 3,
            'silver' => 2,
            default => 1,
        };
    }

    public function toDisplayCard(): array
    {
        return [
            'id' => $this->order->id,
            'queue_number' => $this->order->queue_number,
            'plate_number' => strtoupper($this->order->plate_number),
            'customer_name' => $this->order->customer_name,
            'bay_code' => $this->order->washBay->bay_code,
            'bay_name' => $this->order->washBay->name,
            'package_name' => $this->order->servicePackage->name,
            'category' => $this->order->servicePackage->category,
            'vehicle_name' => $this->order->vehicleType->name,
            'staff_name' => $this->order->staff->name,
            'member_tier' => $this->order->membership?->tier,
            'priority_weight' => $this->getPriorityWeight(),
            'status' => $this->order->status,
            'status_label' => $this->getStatusLabel(),
            'notes' => $this->order->notes,
            'formatted_total' => $this->formatRupiah($this->order->total_price),
            'formatted_duration' => $this->formatDuration($this->order->estimated_minutes),
        ];
    }
}
