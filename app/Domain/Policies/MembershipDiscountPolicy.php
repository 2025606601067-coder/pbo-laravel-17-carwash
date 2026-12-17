<?php

declare(strict_types=1);

namespace App\Domain\Policies;

use App\Models\Membership;

final class MembershipDiscountPolicy
{
    public const SILVER_DISCOUNT = 0.05;
    public const GOLD_DISCOUNT = 0.12;
    public const PLATINUM_DISCOUNT = 0.20;

    public static function resolveDiscountRate(?Membership $membership): float
    {
        if ($membership === null || $membership->isExpired()) {
            return 0.0;
        }

        return match (strtolower($membership->tier)) {
            'platinum' => self::PLATINUM_DISCOUNT,
            'gold' => self::GOLD_DISCOUNT,
            'silver' => self::SILVER_DISCOUNT,
            default => 0.0,
        };
    }

    public static function calculateDiscountAmount(float $subtotal, ?Membership $membership): float
    {
        $rate = self::resolveDiscountRate($membership);
        return round($subtotal * $rate, 2);
    }
}