<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'firstname', 'lastname', 'email', 'phone_nbr',
        'default_consumption', 'default_price_per_unit', 'default_vat',
        'is_active', 'type', 'tariff_id',
    ];

    //Relationships
    // Customer → Many Invoices
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // Customer → One Address (recommended for billing systems)
    public function address()
    {
        return $this->hasOne(Address::class);
    }

    public function tariff()
    {
        return $this->belongsTo(\App\Models\Tariff::class);
    }

    public function contracts()
    {
        return $this->hasMany(\App\Models\Contract::class);
    }
}