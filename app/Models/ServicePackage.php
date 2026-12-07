<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    protected $fillable = ['name', 'category', 'base_price', 'base_duration_minutes', 'description'];

    public function transactions()
    {
        return $this->hasMany(WashTransaction::class);
    }
}