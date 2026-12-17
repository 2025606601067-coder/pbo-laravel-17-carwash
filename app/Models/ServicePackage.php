<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServicePackage extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'base_price',
        'duration_minutes',
        'coating_layers',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'float',
            'duration_minutes' => 'integer',
            'coating_layers' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function washOrders(): HasMany
    {
        return $this->hasMany(WashOrder::class);
    }
}