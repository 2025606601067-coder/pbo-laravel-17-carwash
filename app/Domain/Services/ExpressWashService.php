<?php

declare(strict_types=1);

namespace App\Domain\Services;

class ExpressWashService extends AbstractWashService
{
    private bool $includeUnderbodyFlush;

    public function __construct(
        string $serviceName,
        float $basePrice,
        int $baseDurationMinutes,
        float $vehicleMultiplier = 1.0,
        int $vehicleExtraMinutes = 0,
        bool $includeUnderbodyFlush = true
    ) {
        parent::__construct(
            $serviceName,
            $basePrice,
            $baseDurationMinutes,
            $vehicleMultiplier,
            $vehicleExtraMinutes
        );

        $this->includeUnderbodyFlush = $includeUnderbodyFlush;
    }

    /**
     * Materi 7 (Polymorphism): Kalkulasi tarif Express Wash berdasarkan multiplier ukuran bodi.
     */
    public function calculateTotalCost(): float
    {
        $underbodyFee = $this->includeUnderbodyFlush ? 10000.0 : 0.0;
        return round(($this->getBasePrice() * $this->vehicleMultiplier) + $underbodyFee, 2);
    }

    public function estimateDurationMinutes(): int
    {
        return $this->getBaseDurationMinutes() + $this->vehicleExtraMinutes;
    }

    public function getProcessProtocol(): array
    {
        return [
            'Pre-wash High Pressure Rinse & Snow Foam pH-Neutral',
            'Two-Bucket Microfiber Hand Wash',
            'Underbody & Wheel Arch Degreasing',
            'Air-Blow Drying & Interior Vacuum Express',
        ];
    }
}