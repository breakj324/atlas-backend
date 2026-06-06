<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'provider',
        'status',
        'rtp',
    ];

    protected $casts = [
        'rtp' => 'decimal:2',
    ];

    public function bets(): HasMany
    {
        return $this->hasMany(Bet::class);
    }

    public function odds(): HasMany
    {
        return $this->hasMany(Odd::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->bets()
            ->where('result', 'loss')
            ->sum('amount');
    }
}
