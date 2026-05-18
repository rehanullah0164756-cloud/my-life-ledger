<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'timezone', 'currency', 'locale', 'avatar',
        'daily_digest_email', 'loan_reminders', 'on_this_day_notifications',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'            => 'datetime',
            'password'                     => 'hashed',
            'daily_digest_email'           => 'boolean',
            'loan_reminders'               => 'boolean',
            'on_this_day_notifications'    => 'boolean',
        ];
    }

    // ─── Relations ───────────────────────────────────────────────
    public function entries(): HasMany
    {
        return $this->hasMany(Entry::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function financialRecords(): HasMany
    {
        return $this->hasMany(FinancialRecord::class);
    }

    // ─── Accessors ───────────────────────────────────────────────
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/'.$this->avatar)
            : 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=2D6A4F&color=fff';
    }

    // ─── Helpers ─────────────────────────────────────────────────
    public function totalSadaqah(int $year = null): float
    {
        $query = $this->financialRecords()->where('direction', 'sadaqah');
        if ($year) {
            $query->whereYear('created_at', $year);
        }
        return $query->sum('amount');
    }

    public function totalLoansGiven(): float
    {
        return $this->financialRecords()
            ->where('direction', 'loan_given')
            ->where('status', '!=', 'settled')
            ->selectRaw('SUM(amount - amount_paid) as total')
            ->value('total') ?? 0;
    }

    public function totalLoansTaken(): float
    {
        return $this->financialRecords()
            ->where('direction', 'loan_taken')
            ->where('status', '!=', 'settled')
            ->selectRaw('SUM(amount - amount_paid) as total')
            ->value('total') ?? 0;
    }
}
