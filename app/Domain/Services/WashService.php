<?php

namespace App\Domain\Services;

use App\Exceptions\CarWashBusinessException;

abstract class WashService
{
    public static float $taxRate = 0.11;

    private string $serviceName;
    private float $basePrice;
    private string $plateNumber;
    protected float $vehicleMultiplier;
    protected int $baseDurationMinutes;

    public function __construct(
        string $serviceName,
        float $basePrice,
        float $vehicleMultiplier,
        int $baseDurationMinutes,
        string $plateNumber
    ) {
        $this->serviceName = $serviceName;
        $this->setBasePrice($basePrice);
        $this->vehicleMultiplier = $vehicleMultiplier;
        $this->baseDurationMinutes = $baseDurationMinutes;
        $this->setPlateNumber($plateNumber);
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function setBasePrice(float $basePrice): void
    {
        if ($basePrice < 0) {
            throw new CarWashBusinessException('Harga dasar layanan tidak boleh bernilai negatif.', 'INVALID_PRICE');
        }
        $this->basePrice = $basePrice;
    }

    public function getPlateNumber(): string
    {
        return $this->plateNumber;
    }

    public function setPlateNumber(string $plateNumber): void
    {
        $cleaned = strtoupper(trim($plateNumber));
        if (empty($cleaned)) {
            throw new CarWashBusinessException('Nomor polisi kendaraan wajib diisi.', 'EMPTY_PLATE');
        }
        $this->plateNumber = $cleaned;
    }

    public static function generateQueueCode(int $bayNumber): string
    {
        return sprintf('BAY%d-%s-%03d', $bayNumber, date('His'), random_int(1, 999));
    }

    abstract public function calculateTotalCost(): float;

    abstract public function estimateDurationMinutes(): int;

    public function getServiceSummary(): array
    {
        return [
            'service_name' => $this->serviceName,
            'plate_number' => $this->plateNumber,
            'subtotal' => $this->calculateTotalCost(),
            'estimated_minutes' => $this->estimateDurationMinutes(),
        ];
    }
}