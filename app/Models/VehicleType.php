<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'price_multiplier',
        'extra_minutes',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price_multiplier' => 'float',
            'extra_minutes' => 'integer',
        ];
    }

    public function washOrders(): HasMany
    {
        return $this->hasMany(WashOrder::class);
    }
}