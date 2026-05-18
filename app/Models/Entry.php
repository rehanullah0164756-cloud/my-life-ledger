<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'entry_date', 'type', 'title', 'body',
        'location', 'latitude', 'longitude',
        'mood', 'tags', 'contact_ids',
        'is_private', 'is_starred',
        'remind_on', 'reminder_sent',
    ];

    protected function casts(): array
    {
        return [
            'entry_date'    => 'date',
            'remind_on'     => 'date',
            'tags'          => 'array',
            'contact_ids'   => 'array',
            'is_private'    => 'boolean',
            'is_starred'    => 'boolean',
            'reminder_sent' => 'boolean',
            'latitude'      => 'float',
            'longitude'     => 'float',
        ];
    }

    // ─── Relations ───────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function financialRecord(): HasOne
    {
        return $this->hasOne(FinancialRecord::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeOfType(Builder $query, string|array $type): Builder
    {
        return is_array($type)
            ? $query->whereIn('type', $type)
            : $query->where('type', $type);
    }

    public function scopeOnDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('entry_date', $date);
    }

    public function scopeInYear(Builder $query, int $year): Builder
    {
        return $query->whereYear('entry_date', $year);
    }

    public function scopeInMonth(Builder $query, int $year, int $month): Builder
    {
        return $query->whereYear('entry_date', $year)->whereMonth('entry_date', $month);
    }

    public function scopeOnThisDay(Builder $query): Builder
    {
        return $query->whereRaw('DAY(entry_date) = ?', [now()->day])
                     ->whereRaw('MONTH(entry_date) = ?', [now()->month])
                     ->whereYear('entry_date', '<', now()->year);
    }

    public function scopeStarred(Builder $query): Builder
    {
        return $query->where('is_starred', true);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
              ->orWhere('body', 'LIKE', "%{$term}%")
              ->orWhere('location', 'LIKE', "%{$term}%")
              ->orWhereJsonContains('tags', $term);
        });
    }

    // ─── Accessors ───────────────────────────────────────────────
    public function getTypeMetaAttribute(): array
    {
        return config('app.ledger.entry_types')[$this->type] ?? [
            'label' => ucfirst($this->type),
            'icon'  => '📝',
            'color' => '#6B7280',
        ];
    }

    public function getMoodMetaAttribute(): ?array
    {
        if (!$this->mood) return null;
        return config('app.ledger.moods')[$this->mood] ?? null;
    }

    public function isFinancial(): bool
    {
        return in_array($this->type, ['loan_given', 'loan_taken', 'sadaqah', 'purchase']);
    }
}
