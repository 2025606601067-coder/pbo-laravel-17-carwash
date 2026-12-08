<?php

namespace App\Domain\Services;

use App\Exceptions\CarWashBusinessException;

class CeramicCoating extends WashService
{
    private int $coatingLayers;
    private float $perLayerCost = 350000;

    public function __construct(
        string $serviceName,
        float $basePrice,
        float $vehicleMultiplier,
        int $baseDurationMinutes,
        string $plateNumber,
        int $coatingLayers = 1
    ) {
        parent::__construct($serviceName, $basePrice, $vehicleMultiplier, $baseDurationMinutes, $plateNumber);
        $this->setCoatingLayers($coatingLayers);
    }

    public function setCoatingLayers(int $layers): void
    {
        if ($layers < 1 || $layers > 5) {
            throw new CarWashBusinessException('Jumlah lapisan coating harus antara 1 hingga 5 layer.', 'INVALID_COATING_LAYER');
        }
        $this->coatingLayers = $layers;
    }

    public function getCoatingLayers(): int
    {
        return $this->coatingLayers;
    }

    public function calculateTotalCost(): float
    {
        $baseScaled = $this->getBasePrice() * $this->vehicleMultiplier;
        $layerAddition = ($this->coatingLayers - 1) * $this->perLayerCost;
        return round($baseScaled + $layerAddition, 2);
    }

    public function estimateDurationMinutes(): int
    {
        $curingMinutes = $this->coatingLayers * 45;
        return (int) ceil(($this->baseDurationMinutes * $this->vehicleMultiplier) + $curingMinutes);
    }
}