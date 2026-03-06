<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'name', 'customer_type', 'discount_rate', 'discount_fixed',
        'starts_at', 'ends_at', 'is_active'
    ];

    protected $casts = [
        'discount_rate'  => 'decimal:2',
        'discount_fixed' => 'decimal:2',
        'starts_at'      => 'date',
        'ends_at'        => 'date',
        'is_active'      => 'boolean',
    ];

    public function scopeCurrentlyActive($q)
    {
        return $q->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()->toDateString());
            });
    }
}