<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'entry_id', 'user_id', 'contact_id',
        'amount', 'currency', 'direction',
        'person_name', 'purpose',
        'status', 'amount_paid', 'due_date', 'settled_at', 'settlement_notes',
    ];

    protected function casts(): array
    {
        return [
            'amount'      => 'float',
            'amount_paid' => 'float',
            'due_date'    => 'date',
            'settled_at'  => 'date',
        ];
    }

    public function entry(): BelongsTo
    {
        return $this->belongsTo(Entry::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    // ─── Accessors ───────────────────────────────────────────────
    public function getBalanceAttribute(): float
    {
        return $this->amount - $this->amount_paid;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               $this->status !== 'settled';
    }

    // ─── Scopes ──────────────────────────────────────────────────
    public function scopeLoansGiven(Builder $query): Builder
    {
        return $query->where('direction', 'loan_given');
    }

    public function scopeLoansTaken(Builder $query): Builder
    {
        return $query->where('direction', 'loan_taken');
    }

    public function scopeSadaqah(Builder $query): Builder
    {
        return $query->where('direction', 'sadaqah');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeSettled(Builder $query): Builder
    {
        return $query->where('status', 'settled');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', '!=', 'settled')
                     ->whereNotNull('due_date')
                     ->where('due_date', '<', now()->toDateString());
    }
}
