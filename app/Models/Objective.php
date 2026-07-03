<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Objective extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'parent_objective_id', 'title', 'description',
        'timeframe', 'start_date', 'end_date', 'progress_percentage',
        'status', 'metric_type', 'metric_target', 'metric_current',
    ];

    protected function casts(): array
    {
        return [
            'start_date'          => 'date',
            'end_date'            => 'date',
            'progress_percentage' => 'integer',
            'metric_target'       => 'decimal:2',
            'metric_current'      => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Objective::class, 'parent_objective_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Objective::class, 'parent_objective_id');
    }

    public function getIsAchievedAttribute(): bool
    {
        return $this->status === 'achieved' || $this->progress_percentage >= 100;
    }

    public function getDaysRemainingAttribute(): int
    {
        return (int) max(0, today()->diffInDays($this->end_date, false));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByTimeframe($query, string $timeframe)
    {
        return $query->where('timeframe', $timeframe);
    }
}