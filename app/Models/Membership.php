<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $expires_at
 */
class Membership extends Model
{
    protected $fillable = [
        'member_code',
        'customer_name',
        'phone',
        'plate_number',
        'tier',
        'total_visits',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'total_visits' => 'integer',
            'expires_at' => 'date',
        ];
    }

    public function washOrders(): HasMany
    {
        return $this->hasMany(WashOrder::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->copy()->endOfDay()->isPast();
    }
}
