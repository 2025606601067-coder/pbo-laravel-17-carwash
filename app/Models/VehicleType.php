<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    protected $fillable = ['name', 'price_multiplier', 'description'];

    public function transactions()
    {
        return $this->hasMany(WashTransaction::class);
    }
}