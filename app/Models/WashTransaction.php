<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WashTransaction extends Model
{
    protected $fillable = [
        'queue_code', 'user_id', 'vehicle_type_id', 'service_package_id',
        'staff_id', 'membership_id', 'customer_name', 'plate_number',
        'bay_number', 'coating_layers', 'include_vacuum', 'subtotal',
        'discount_amount', 'tax_amount', 'total_price', 'estimated_minutes', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function servicePackage()
    {
        return $this->belongsTo(ServicePackage::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }
}