<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'avatar_url', 'timezone',
        'locale', 'daily_goal_score', 'energy_level', 'level',
        'xp', 'theme_preference', 'onboarding_done',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'onboarding_done'   => 'boolean',
            'daily_goal_score'  => 'integer',
            'level'             => 'integer',
            'xp'                => 'integer',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn (User $user) => $user->uuid ??= Str::uuid()->toString());
    }

    // Relations
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function habits(): HasMany
    {
        return $this->hasMany(Habit::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function objectives(): HasMany
    {
        return $this->hasMany(Objective::class);
    }

    public function dailyLogs(): HasMany
    {
        return $this->hasMany(DailyLog::class);
    }

    public function energyLogs(): HasMany
    {
        return $this->hasMany(EnergyLog::class);
    }

    public function badges(): BelongsToMany
{
    return $this->belongsToMany(Badge::class, 'user_badges')
                ->withPivot('earned_at')
                ->orderByPivot('earned_at', 'desc');
}

    // Accessors
    public function getXpForNextLevelAttribute(): int
    {
        return $this->level * 150;
    }

    public function getXpProgressPercentageAttribute(): float
    {
        $required = $this->xp_for_next_level;
        $previousRequired = ($this->level - 1) * 150;
        $current = $this->xp - $previousRequired;
        $needed = $required - $previousRequired;

        return $needed > 0 ? min(100, round(($current / $needed) * 100, 1)) : 100;
    }

    // Scopes
    public function scopeWithOnboardingDone($query)
    {
        return $query->where('onboarding_done', true);
    }

    public function todayLog(): ?DailyLog
    {
        return $this->dailyLogs()->where('date', today())->first();
    }
}