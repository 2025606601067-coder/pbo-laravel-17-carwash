<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WashOrder extends Model
{
    protected $fillable = [
        'queue_number',
        'plate_number',
        'customer_name',
        'vehicle_type_id',
        'service_package_id',
        'wash_bay_id',
        'membership_id',
        'staff_id',
        'subtotal',
        'discount_amount',
        'total_price',
        'estimated_minutes',
        'status',
        'notes',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'total_price' => 'float',
            'estimated_minutes' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class);
    }

    public function washBay(): BelongsTo
    {
        return $this->belongsTo(WashBay::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}