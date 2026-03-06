<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = [
        'name', 'customer_type', 'price_per_unit', 'vat', 'is_active'
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:4',
        'vat'            => 'decimal:2',
        'is_active'      => 'boolean',
    ];
}
