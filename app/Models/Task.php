<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'parent_task_id', 'title', 'description',
        'priority', 'type', 'status', 'scheduled_date', 'start_time', 'end_time',
        'estimated_duration', 'actual_duration', 'is_recurring', 'recurrence_rule',
        'xp_earned', 'completed_at', 'position',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date'  => 'date',
            'completed_at'    => 'datetime',
            'is_recurring'    => 'boolean',
            'recurrence_rule' => 'array',
            'position'        => 'integer',
            'xp_earned'       => 'integer',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn (Task $task) => $task->uuid ??= Str::uuid()->toString());
    }

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function parentTask(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_task_id');
    }

    // Accessors
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === 'completed';
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->scheduled_date->isPast()
            && ! $this->is_completed
            && $this->status !== 'skipped';
    }

    public function getSubtaskProgressAttribute(): int
    {
        $total = $this->subtasks()->count();
        if ($total === 0) return 0;

        $done = $this->subtasks()->where('status', 'completed')->count();
        return (int) round(($done / $total) * 100);
    }

    public function getXpValueAttribute(): int
    {
        return match ($this->priority) {
            'critical' => 50,
            'high'     => 30,
            'medium'   => 20,
            'low'      => 10,
            default    => 10,
        };
    }

    // Scopes
    public function scopeForDate($query, string $date)
    {
        return $query->where('scheduled_date', $date);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCritical($query)
    {
        return $query->where('priority', 'critical');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position')->orderBy('start_time');
    }
}