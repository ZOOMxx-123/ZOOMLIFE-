<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmptyUserSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────
        // UTILISATEUR VIDE — Niveau 0
        // ─────────────────────────────────────────
        $user = User::updateOrCreate(
            ['email' => 'demo@zoomlife.app'],
            [
                'uuid'             => Str::uuid()->toString(),
                'name'             => 'ZOOMxx',
                'password'         => Hash::make('password'),
                'timezone'         => 'Africa/Casablanca',
                'locale'           => 'fr',
                'daily_goal_score' => 15,
                'energy_level'     => 'medium',
                'level'            => 1,
                'xp'               => 0,
                'theme_preference' => 'dark',
                'onboarding_done'  => true,
            ]
        );

        // ─────────────────────────────────────────
        // CATEGORIES SYSTEME PAR DEFAUT
        // ─────────────────────────────────────────
        $categories = [
            ['name' => 'Travail',  'icon' => '💼', 'color' => '#6366f1', 'is_system' => true],
            ['name' => 'Etudes',   'icon' => '📚', 'color' => '#38bdf8', 'is_system' => true],
            ['name' => 'Sante',    'icon' => '❤️',  'color' => '#f43f5e', 'is_system' => true],
            ['name' => 'Sport',    'icon' => '⚡',  'color' => '#10b981', 'is_system' => true],
            ['name' => 'Famille',  'icon' => '🏠',  'color' => '#f59e0b', 'is_system' => true],
            ['name' => 'Loisirs',  'icon' => '🎮',  'color' => '#a78bfa', 'is_system' => false],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'slug'    => \Illuminate\Support\Str::slug($cat['name']),
                ],
                array_merge($cat, ['user_id' => $user->id])
            );
        }

        $this->command->info('');
        $this->command->info('✅ Utilisateur vide cree avec succes !');
        $this->command->info('📧 Email    : demo@zoomlife.app');
        $this->command->info('🔒 Password : password');
        $this->command->info('⚡ Niveau   : 1 | XP : 0');
        $this->command->info('');
    }
}