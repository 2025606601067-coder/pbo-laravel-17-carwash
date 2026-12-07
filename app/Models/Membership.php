<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = ['member_code', 'customer_name', 'plate_number', 'phone', 'tier', 'wash_count'];

    public function transactions()
    {
        return $this->hasMany(WashTransaction::class);
    }
}