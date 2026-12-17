<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\WashOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class DetailingReportService
{
    /**
     * Menyusun ringkasan rekapitulasi pendapatan & kinerja layanan dalam rentang tanggal selesai transaksi.
     *
     * @return array<string, mixed>
     */
    public function generateSummary(Carbon $startDate, Carbon $endDate): array
    {
        $start = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->endOfDay();

        if ($start->gt($end)) {
            throw new InvalidArgumentException('Tanggal mulai tidak boleh melebihi tanggal akhir.');
        }

        /** @var \Illuminate\Database\Eloquent\Collection<int, WashOrder> $orders */
        $orders = WashOrder::with(['servicePackage', 'vehicleType', 'staff', 'membership'])
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereBetween('completed_at', [$start, $end])
            ->get();

        $expressRevenue = $orders
            ->filter(fn (WashOrder $o): bool => $o->servicePackage->category === 'express_wash')
            ->sum('total_price');

        $coatingRevenue = $orders
            ->filter(fn (WashOrder $o): bool => $o->servicePackage->category === 'ceramic_coating')
            ->sum('total_price');

        /** @var Collection<int, User> $staffPerformance */
        $staffPerformance = User::withCount([
            'washOrders as completed_jobs' => fn ($q) => $q
                ->where('status', 'completed')
                ->whereNotNull('completed_at')
                ->whereBetween('completed_at', [$start, $end]),
        ])->withSum([
            'washOrders as total_revenue' => fn ($q) => $q
                ->where('status', 'completed')
                ->whereNotNull('completed_at')
                ->whereBetween('completed_at', [$start, $end]),
        ], 'total_price')->get();

        return [
            'orders' => $orders,
            'total_transactions' => $orders->count(),
            'gross_subtotal' => (float) $orders->sum('subtotal'),
            'total_discount' => (float) $orders->sum('discount_amount'),
            'net_revenue' => (float) $orders->sum('total_price'),
            'express_revenue' => (float) $expressRevenue,
            'coating_revenue' => (float) $coatingRevenue,
            'staff_performance' => $staffPerformance,
        ];
    }
}