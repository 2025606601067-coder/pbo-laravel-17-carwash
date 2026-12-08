<?php

namespace App\Domain\Services;

class ExpressWash extends WashService
{
    private bool $includeVacuum;
    private float $vacuumFee = 25000;

    public function __construct(
        string $serviceName,
        float $basePrice,
        float $vehicleMultiplier,
        int $baseDurationMinutes,
        string $plateNumber,
        bool $includeVacuum = false
    ) {
        parent::__construct($serviceName, $basePrice, $vehicleMultiplier, $baseDurationMinutes, $plateNumber);
        $this->includeVacuum = $includeVacuum;
    }

    public function calculateTotalCost(): float
    {
        $cost = $this->getBasePrice() * $this->vehicleMultiplier;
        if ($this->includeVacuum) {
            $cost += $this->vacuumFee;
        }
        return round($cost, 2);
    }

    public function estimateDurationMinutes(): int
    {
        $extraTime = $this->includeVacuum ? 15 : 0;
        return (int) ceil(($this->baseDurationMinutes * $this->vehicleMultiplier) + $extraTime);
    }
}