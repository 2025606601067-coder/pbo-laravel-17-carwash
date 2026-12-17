<?php

declare(strict_types=1);

namespace App\Traits;

trait HasRupiahFormatter
{
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function formatDuration(int $minutes): string
    {
        if ($minutes < 60) {
            return "{$minutes} menit";
        }

        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        return $remaining > 0
            ? "{$hours} jam {$remaining} mnt"
            : "{$hours} jam";
    }
}