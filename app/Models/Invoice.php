<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'user_id', 'invoice_number', 'amount', 'tax_amount',
        'status', 'due_date', 'paid_at', 'notes',
    ];

    // Old: $dates instead of $casts
    protected $dates = ['due_date', 'paid_at', 'created_at', 'updated_at'];

    // Old accessor syntax
    public function getTotalAttribute()
    {
        return $this->amount + $this->tax_amount;
    }

    public function getFormattedAmountAttribute()
    {
        // Deprecated: using number_format directly instead of Money casts
        return '$' . number_format($this->amount / 100, 2);
    }

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'paid' && $this->due_date < now();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Old scope pattern
    public function scopeUnpaid($query)
    {
        return $query->where('status', '!=', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'paid')
                     ->where('due_date', '<', now());
    }
}
