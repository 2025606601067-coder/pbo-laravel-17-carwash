<?php

declare(strict_types=1);

namespace App\Domain\Services;

use App\Exceptions\InvalidWashServiceException;

class CeramicCoatingService extends AbstractWashService
{
    private int $coatingLayers;
    private const LAYER_CHEMICAL_COST = 175000.0;
    private const CURING_MINUTES_PER_LAYER = 35;

    public function __construct(
        string $serviceName,
        float $basePrice,
        int $baseDurationMinutes,
        float $vehicleMultiplier = 1.0,
        int $vehicleExtraMinutes = 0,
        int $coatingLayers = 2
    ) {
        parent::__construct(
            $serviceName,
            $basePrice,
            $baseDurationMinutes,
            $vehicleMultiplier,
            $vehicleExtraMinutes
        );

        if ($coatingLayers < 1 || $coatingLayers > 5) {
            throw new InvalidWashServiceException('Jumlah lapisan Ceramic Coating harus antara 1 hingga 5 layer.');
        }

        $this->coatingLayers = $coatingLayers;
    }

    public function calculateTotalCost(): float
    {
        $baseScaled = $this->getBasePrice() * $this->vehicleMultiplier;
        $layerCost = $this->coatingLayers * self::LAYER_CHEMICAL_COST;

        return round($baseScaled + $layerCost, 2);
    }

    public function estimateDurationMinutes(): int
    {
        $curingTime = $this->coatingLayers * self::CURING_MINUTES_PER_LAYER;
        return $this->getBaseDurationMinutes() + $this->vehicleExtraMinutes + $curingTime;
    }

    public function getProcessProtocol(): array
    {
        return [
            'Chemical Decontamination & Clay Bar Treatment',
            'Multi-Stage Paint Correction & Swirl Removal',
            "IPA Panel Wipe & Application of {$this->coatingLayers}-Layer 9H Nano Ceramic",
            'Infrared Lamp Curing & Hydrophobic Beading Inspection',
        ];
    }
}