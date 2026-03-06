<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'customer_id', 'title', 'file_path', 'original_name',
        'sent_at', 'signed_at'
    ];

    protected $casts = [
        'sent_at'   => 'datetime',
        'signed_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}