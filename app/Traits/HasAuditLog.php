<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait HasAuditLog
{
    public function recordAudit(string $action, array $context = []): void
    {
        Log::info("[CARWASH-AUDIT] {$action}", $context);
    }

    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}