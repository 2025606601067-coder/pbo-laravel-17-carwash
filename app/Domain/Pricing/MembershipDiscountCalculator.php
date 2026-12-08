<?php

namespace App\Domain\Pricing;

final class MembershipDiscountCalculator
{
    private const TIER_RATES = [
        'silver' => 0.05,
        'gold' => 0.10,
        'platinum' => 0.20,
    ];

    final public function calculateDiscount(float $subtotal, ?string $tier): float
    {
        if (!$tier || !isset(self::TIER_RATES[$tier])) {
            return 0.0;
        }
        return round($subtotal * self::TIER_RATES[$tier], 2);
    }

    final public function getTierPercentage(?string $tier): int
    {
        if (!$tier || !isset(self::TIER_RATES[$tier])) {
            return 0;
        }
        return (int) (self::TIER_RATES[$tier] * 100);
    }
}