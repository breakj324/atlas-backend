<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'email',
        'balance',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    // ─── Relations ───────────────────────────────────────────────────────────

    public function bets(): HasMany
    {
        return $this->hasMany(Bet::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ─── Computed ────────────────────────────────────────────────────────────

    public function getTotalBetsAttribute(): int
    {
        return $this->bets()->count();
    }

    public function getTotalWinsAttribute(): int
    {
        return $this->bets()->where('result', 'win')->count();
    }
}
