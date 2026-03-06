<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class Invoice extends Model
{
    use HasFactory;

    public const STATUS_DRAFT   = 'draft';
    public const STATUS_SENT    = 'sent';
    public const STATUS_VIEWED  = 'viewed';
    public const STATUS_OVERDUE = 'overdue';
    public const STATUS_PAID    = 'paid';
    public const STATUS_VOID    = 'void';

    protected $fillable = [
        'invoice_number',
        'customer_id',

        'is_yearly',
        'billing_month',
        'billing_year',

        'consumption',
        'price_per_unit',
        'vat',

        // IMPORTANT: keep this if your table has an amount column
        'amount',

        'status',
        'issue_date',
        'due_date',

        'sent_at',
        'viewed_at',
        'paid_at',

        'is_reminded',
        'reminder_count',
        'last_reminded_at',

        'discount_rate',
        'discount_amount',

        'late_fee_rate',
        'late_fee_amount',
        'late_fee_applied_at',
    ];

    protected $casts = [
        'is_yearly'      => 'boolean',
        'billing_month'  => 'integer',
        'billing_year'   => 'integer',

        'consumption'    => 'decimal:2',
        'price_per_unit' => 'decimal:4',
        'vat'            => 'decimal:2',
        'amount'         => 'decimal:2',

        'status'         => 'string',

        'issue_date'       => 'date',
        'due_date'         => 'date',
        'sent_at'          => 'datetime',
        'viewed_at'        => 'datetime',
        'paid_at'          => 'datetime',

        'is_reminded'      => 'boolean',
        'reminder_count'   => 'integer',
        'last_reminded_at' => 'datetime',

        'discount_rate'      => 'decimal:2',
        'discount_amount'    => 'decimal:2',

        'late_fee_rate' => 'decimal:2',
        'late_fee_amount' => 'decimal:2',
        'late_fee_applied_at' => 'datetime',
    ];

    protected $attributes = [
        'status'         => self::STATUS_DRAFT,
        'is_yearly'      => false,
        'is_reminded'    => false,
        'reminder_count' => 0,
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function getBillingMonthFormattedAttribute(): ?string
    {
        if ($this->billing_month === null) return null;
        return sprintf('%02d', (int) $this->billing_month);
    }

    public function getBillingMonthNameAttribute(): ?string
    {
        if ($this->billing_month === null) return null;
        return date('F', mktime(0, 0, 0, (int) $this->billing_month, 1));
    }

    // Net amount (without VAT)
    public function getNetAmountAttribute(): float
    {
        return round(((float) $this->consumption) * ((float) $this->price_per_unit), 2);
    }

    // VAT amount (value, not percent)
    public function getVatAmountAttribute(): float
    {
        return round($this->net_amount * (((float) $this->vat) / 100), 2);
    }

    // Total amount (with VAT) computed from inputs
    public function getTotalAmountAttribute(): float
    {
        return round($this->net_amount + $this->vat_amount, 2);
    }

    // If you still want an alias, DO NOT override amount
    public function getComputedAmountAttribute(): float
    {
        return $this->total_amount;
    }

    public function scopeUnpaid(Builder $q): Builder
    {
        return $q->whereNotIn('status', [self::STATUS_PAID, self::STATUS_VOID]);
    }

    public function scopeDue(Builder $q): Builder
    {
        return $q->whereDate('due_date', '<=', now()->toDateString());
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->unpaid()->whereDate('due_date', '<', now()->toDateString());
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isOverdue(): bool
    {
        return !$this->isPaid() && Carbon::parse($this->due_date)->isPast();
    }

    public function shouldSendReminder(int $cooldownDays = 7): bool
    {
        if ($this->isPaid() || $this->status === self::STATUS_VOID) {
            return false;
        }

        if (!Carbon::parse($this->due_date)->isPast()) {
            return false;
        }

        if ($this->last_reminded_at === null) {
            return true;
        }

        return Carbon::parse($this->last_reminded_at)->lte(now()->subDays($cooldownDays));
    }
}