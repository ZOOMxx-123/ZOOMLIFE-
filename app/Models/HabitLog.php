<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'habit_id', 'logged_date', 'status', 'count', 'note',
    ];

    protected function casts(): array
    {
        return [
            'logged_date' => 'date',
            'count'       => 'integer',
            'created_at'  => 'datetime',
        ];
    }

    public function habit(): BelongsTo
    {
        return $this->belongsTo(Habit::class);
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->status === 'done';
    }
}