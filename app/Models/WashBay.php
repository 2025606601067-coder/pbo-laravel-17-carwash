<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WashBay extends Model
{
    protected $fillable = [
        'bay_code',
        'name',
        'bay_type',
        'status',
    ];

    public function washOrders(): HasMany
    {
        return $this->hasMany(WashOrder::class);
    }

    public function activeOrder(): HasOne
    {
        return $this->hasOne(WashOrder::class)
            ->whereIn('status', ['waiting', 'in_progress'])
            ->latestOfMany();
    }
}