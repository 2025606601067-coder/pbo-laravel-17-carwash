<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';
    protected $fillable = ['name', 'specialty', 'status'];

    public function transactions()
    {
        return $this->hasMany(WashTransaction::class);
    }
}