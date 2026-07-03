<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'slug'        => 'premier-pas',
                'name'        => 'Premier Pas',
                'description' => 'Complète ta première tâche',
                'icon'        => 'star',
                'color'       => '#34d399',
                'condition'   => ['type' => 'tasks_completed', 'threshold' => 1],
                'rarity'      => 'common',
                'xp_reward'   => 50,
            ],
            [
                'slug'        => 'semaine-parfaite',
                'name'        => 'Semaine Parfaite',
                'description' => '7 jours consécutifs à 100% de complétion',
                'icon'        => 'fire',
                'color'       => '#f59e0b',
                'condition'   => ['type' => 'perfect_week', 'threshold' => 7],
                'rarity'      => 'rare',
                'xp_reward'   => 300,
            ],
            [
                'slug'        => 'centurion',
                'name'        => 'Centurion',
                'description' => '100 tâches complétées au total',
                'icon'        => 'shield-check',
                'color'       => '#38bdf8',
                'condition'   => ['type' => 'tasks_completed', 'threshold' => 100],
                'rarity'      => 'rare',
                'xp_reward'   => 500,
            ],
            [
                'slug'        => 'maitre-habitudes',
                'name'        => 'Maître des Habitudes',
                'description' => 'Streak de 30 jours sur une habitude',
                'icon'        => 'sparkles',
                'color'       => '#a78bfa',
                'condition'   => ['type' => 'habit_streak', 'threshold' => 30],
                'rarity'      => 'epic',
                'xp_reward'   => 1000,
            ],
            [
                'slug'        => 'niveau-10',
                'name'        => 'Niveau 10',
                'description' => 'Atteindre le niveau 10',
                'icon'        => 'trophy',
                'color'       => '#a78bfa',
                'condition'   => ['type' => 'level_reached', 'threshold' => 10],
                'rarity'      => 'epic',
                'xp_reward'   => 2000,
            ],
            [
                'slug'        => 'perfectionniste',
                'name'        => 'Perfectionniste',
                'description' => 'Score parfait 20/20 sur 5 jours consécutifs',
                'icon'        => 'crown',
                'color'       => '#fbbf24',
                'condition'   => ['type' => 'perfect_score_streak', 'threshold' => 5],
                'rarity'      => 'legendary',
                'xp_reward'   => 5000,
            ],
            [
                'slug'        => 'objectif-atteint',
                'name'        => 'Objectif Atteint',
                'description' => 'Compléter son premier objectif',
                'icon'        => 'flag',
                'color'       => '#34d399',
                'condition'   => ['type' => 'objectives_achieved', 'threshold' => 1],
                'rarity'      => 'common',
                'xp_reward'   => 200,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}