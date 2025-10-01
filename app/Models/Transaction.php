<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'customer_id',
        'amount',
        'type',
        'description',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Accessor for formatted amount
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2);
    }

    // Scope for filtering by type
    public function scopeGive($query)
    {
        return $query->where('type', 'give');
    }

    public function scopeReceive($query)
    {
        return $query->where('type', 'receive');
    }

    // Scope for filtering by customer
    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }
}
