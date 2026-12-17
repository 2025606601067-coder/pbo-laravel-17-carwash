<?php

declare(strict_types=1);

namespace App\Domain\Services;

use App\Exceptions\InvalidWashServiceException;
use App\Traits\HasRupiahFormatter;
use Illuminate\Support\Facades\Log;

abstract class AbstractWashService
{
    use HasRupiahFormatter;

    private float $basePrice;
    private int $baseDurationMinutes;
    protected float $vehicleMultiplier;
    protected int $vehicleExtraMinutes;
    protected string $serviceName;

    /**
     * Materi 4: Constructor untuk menginisialisasi & memvalidasi state objek.
     */
    public function __construct(
        string $serviceName,
        float $basePrice,
        int $baseDurationMinutes,
        float $vehicleMultiplier = 1.0,
        int $vehicleExtraMinutes = 0
    ) {
        $this->serviceName = $serviceName;
        $this->setBasePrice($basePrice);
        $this->setBaseDurationMinutes($baseDurationMinutes);

        if (!is_finite($vehicleMultiplier) || $vehicleMultiplier < 1.0) {
            throw new InvalidWashServiceException('Pengali harga kendaraan minimal 1.00x.');
        }

        if ($vehicleExtraMinutes < 0) {
            throw new InvalidWashServiceException('Tambahan durasi kendaraan tidak boleh bernilai negatif.');
        }

        $this->vehicleMultiplier = $vehicleMultiplier;
        $this->vehicleExtraMinutes = $vehicleExtraMinutes;
    }

    /**
     * Materi 4: Destructor untuk audit trail saat objek selesai diproses.
     */
    public function __destruct()
    {
        Log::debug("[PBO Lifecycle] Objek layanan '{$this->serviceName}' selesai dieksekusi dari memori.");
    }

    /**
     * Materi 5: Encapsulation Getter & Setter dengan proteksi nilai bisnis.
     */
    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function setBasePrice(float $price): void
    {
        if (!is_finite($price) || $price <= 0) {
            throw new InvalidWashServiceException('Harga dasar layanan harus lebih besar dari Rp 0.');
        }

        $this->basePrice = $price;
    }

    public function getBaseDurationMinutes(): int
    {
        return $this->baseDurationMinutes;
    }

    public function setBaseDurationMinutes(int $minutes): void
    {
        if ($minutes < 10) {
            throw new InvalidWashServiceException('Durasi minimal layanan cuci/detailing adalah 10 menit.');
        }

        $this->baseDurationMinutes = $minutes;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    /**
     * Materi 8: Abstract Methods yang wajib di-override oleh seluruh child class.
     */
    abstract public function calculateTotalCost(): float;

    abstract public function estimateDurationMinutes(): int;

    /**
     * @return array<int, string>
     */
    abstract public function getProcessProtocol(): array;
}
