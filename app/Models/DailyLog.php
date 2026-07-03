<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date', 'calculated_score', 'manual_score',
        'mood', 'energy_morning', 'tasks_total', 'tasks_completed',
        'tasks_critical_total', 'tasks_critical_done', 'time_scheduled',
        'time_completed', 'journal_positive', 'journal_improvement',
        'journal_feeling', 'xp_gained_today',
    ];

    protected function casts(): array
    {
        return [
            'date'             => 'date',
            'calculated_score' => 'decimal:2',
            'manual_score'     => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // final_score = manual_score ?? calculated_score
    public function getFinalScoreAttribute(): float
    {
        return (float) ($this->manual_score ?? $this->calculated_score);
    }

    public function getCompletionRateAttribute(): float
    {
        if ($this->tasks_total === 0) return 0;
        return round(($this->tasks_completed / $this->tasks_total) * 100, 1);
    }

    public function getScoreColorAttribute(): string
    {
        $score = $this->final_score;
        return match (true) {
            $score >= 18 => 'text-amber-400',    // Or
            $score >= 14 => 'text-emerald-400',  // Vert
            $score >= 10 => 'text-amber-500',    // Jaune
            default      => 'text-rose-500',     // Rouge
        };
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('date', '>=', today()->subDays($days));
    }
}