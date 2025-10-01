<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'address',
        'details',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Get customer balance (receive - give)
    public function getBalanceAttribute(): float
    {
        $received = $this->transactions()->where('type', 'receive')->sum('amount');
        $given = $this->transactions()->where('type', 'give')->sum('amount');

        return $received - $given;
    }

    // Get total received amount
    public function getTotalReceivedAttribute(): float
    {
        return $this->transactions()->where('type', 'receive')->sum('amount');
    }

    // Get total given amount
    public function getTotalGivenAttribute(): float
    {
        return $this->transactions()->where('type', 'give')->sum('amount');
    }
}
