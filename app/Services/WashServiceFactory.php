<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Services\AbstractWashService;
use App\Domain\Services\CeramicCoatingService;
use App\Domain\Services\ExpressWashService;
use App\Exceptions\InvalidWashServiceException;
use App\Models\ServicePackage;
use App\Models\VehicleType;

class WashServiceFactory
{
    /**
     * Materi 10 (Static Method): Membentuk objek polimorfik ExpressWash atau CeramicCoating.
     */
    public static function make(ServicePackage $package, VehicleType $vehicle): AbstractWashService
    {
        return match ($package->category) {
            'express_wash' => new ExpressWashService(
                serviceName: $package->name,
                basePrice: $package->base_price,
                baseDurationMinutes: $package->duration_minutes,
                vehicleMultiplier: $vehicle->price_multiplier,
                vehicleExtraMinutes: $vehicle->extra_minutes,
                includeUnderbodyFlush: true
            ),
            'ceramic_coating' => new CeramicCoatingService(
                serviceName: $package->name,
                basePrice: $package->base_price,
                baseDurationMinutes: $package->duration_minutes,
                vehicleMultiplier: $vehicle->price_multiplier,
                vehicleExtraMinutes: $vehicle->extra_minutes,
                coatingLayers: $package->coating_layers
            ),
            default => throw new InvalidWashServiceException("Kategori layanan '{$package->category}' tidak dikenali."),
        };
    }
}
