<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'slug', 'name', 'description', 'icon', 'color',
        'condition', 'rarity', 'xp_reward',
    ];

    protected function casts(): array
    {
        return [
            'condition' => 'array',
            'xp_reward' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_badges')
                    ->withPivot('earned_at');
    }

    public function getRarityColorAttribute(): string
    {
        return match ($this->rarity) {
            'common'    => 'text-zinc-400',
            'rare'      => 'text-sky-400',
            'epic'      => 'text-violet-400',
            'legendary' => 'text-amber-400',
            default     => 'text-zinc-400',
        };
    }
}