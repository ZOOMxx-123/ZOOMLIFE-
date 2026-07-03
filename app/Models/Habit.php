<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description', 'icon', 'color',
        'frequency', 'target_count', 'unit', 'streak_current',
        'streak_max', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'frequency'    => 'array',
            'is_active'    => 'boolean',
            'target_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    public function logForDate(string $date): ?HabitLog
    {
        return $this->logs()->where('logged_date', $date)->first();
    }

    public function isScheduledFor(string $dayOfWeek): bool
    {
        // 0=Dimanche, 1=Lundi, ..., 6=Samedi
        return in_array((int) $dayOfWeek, $this->frequency, true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}