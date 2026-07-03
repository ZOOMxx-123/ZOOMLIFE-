<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DailyLog;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\Objective;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'utilisateur de démo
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
                'level'            => 3,
                'xp'               => 620,
                'theme_preference' => 'dark',
                'onboarding_done'  => true,
            ]
        );

        // Catégories système
        $categoryData = [
            ['name' => 'Travail',  'icon' => 'briefcase',   'color' => '#6366f1', 'is_system' => true],
            ['name' => 'Études',   'icon' => 'academic-cap','color' => '#38bdf8', 'is_system' => true],
            ['name' => 'Santé',    'icon' => 'heart',        'color' => '#f43f5e', 'is_system' => true],
            ['name' => 'Sport',    'icon' => 'bolt',         'color' => '#10b981', 'is_system' => true],
            ['name' => 'Famille',  'icon' => 'home',         'color' => '#f59e0b', 'is_system' => true],
        ];

        $categories = [];
        foreach ($categoryData as $data) {
            $cat = Category::updateOrCreate(
                ['user_id' => $user->id, 'slug' => Str::slug($data['name'])],
                array_merge($data, ['user_id' => $user->id])
            );
            $categories[$data['name']] = $cat;
        }

        // Tâches pour aujourd'hui et les 5 derniers jours
        $today = now()->toDateString();
        $taskTemplates = [
            ['title' => 'Réviser architecture Laravel',    'priority' => 'critical', 'category' => 'Études',  'start_time' => '09:00', 'end_time' => '10:30', 'estimated_duration' => 90],
            ['title' => 'Implémenter les migrations DB',   'priority' => 'high',     'category' => 'Études',  'start_time' => '10:30', 'end_time' => '12:00', 'estimated_duration' => 90],
            ['title' => 'Réunion équipe projet',           'priority' => 'high',     'category' => 'Travail', 'start_time' => '14:00', 'end_time' => '15:00', 'estimated_duration' => 60],
            ['title' => 'Séance de sport 30 min',          'priority' => 'medium',   'category' => 'Sport',   'start_time' => '07:00', 'end_time' => '07:30', 'estimated_duration' => 30],
            ['title' => 'Lire documentation Livewire',     'priority' => 'medium',   'category' => 'Études',  'start_time' => '15:30', 'end_time' => '16:30', 'estimated_duration' => 60],
            ['title' => 'Préparer présentation PFE',       'priority' => 'critical', 'category' => 'Études',  'start_time' => '16:30', 'end_time' => '18:00', 'estimated_duration' => 90],
            ['title' => 'Méditation matinale',             'priority' => 'low',      'category' => 'Santé',   'start_time' => '06:30', 'end_time' => '06:45', 'estimated_duration' => 15],
            ['title' => 'Appel famille',                   'priority' => 'medium',   'category' => 'Famille', 'start_time' => '20:00', 'end_time' => '20:30', 'estimated_duration' => 30],
            ['title' => 'Code review GitHub',              'priority' => 'high',     'category' => 'Travail', 'start_time' => '11:00', 'end_time' => '12:00', 'estimated_duration' => 60],
            ['title' => 'Boire 8 verres d\'eau',           'priority' => 'low',      'category' => 'Santé',   'start_time' => null,     'end_time' => null,     'estimated_duration' => null],
        ];

        for ($i = 0; $i < 5; $i++) {
            $date = now()->subDays($i)->toDateString();
            foreach (array_slice($taskTemplates, 0, 6) as $idx => $tpl) {
                $isToday = $i === 0;
                $status = $isToday
                    ? ($idx < 2 ? 'completed' : 'pending')
                    : ($idx < 5 ? 'completed' : 'skipped');

                Task::create([
                    'uuid'               => Str::uuid()->toString(),
                    'user_id'            => $user->id,
                    'category_id'        => $categories[$tpl['category']]->id,
                    'title'              => $tpl['title'],
                    'priority'           => $tpl['priority'],
                    'type'               => 'obligation',
                    'status'             => $status,
                    'scheduled_date'     => $date,
                    'start_time'         => $tpl['start_time'],
                    'end_time'           => $tpl['end_time'],
                    'estimated_duration' => $tpl['estimated_duration'],
                    'actual_duration'    => $status === 'completed' ? $tpl['estimated_duration'] : null,
                    'xp_earned'          => $status === 'completed' ? match ($tpl['priority']) {
                        'critical' => 50, 'high' => 30, 'medium' => 20, default => 10,
                    } : 0,
                    'completed_at'       => $status === 'completed' ? now()->subDays($i) : null,
                    'position'           => $idx,
                ]);
            }
        }

        // Habitudes
        $habitData = [
            ['title' => 'Boire 2L d\'eau',  'icon' => 'beaker',        'color' => '#38bdf8', 'frequency' => [1,2,3,4,5,6,0], 'unit' => 'verres', 'target_count' => 8,  'streak_current' => 12, 'streak_max' => 12],
            ['title' => 'Lire 30 minutes',  'icon' => 'book-open',      'color' => '#a78bfa', 'frequency' => [1,2,3,4,5],     'unit' => 'pages',  'target_count' => 20, 'streak_current' => 5,  'streak_max' => 18],
            ['title' => 'Sport matin',       'icon' => 'bolt',           'color' => '#10b981', 'frequency' => [1,3,5],         'unit' => null,     'target_count' => 1,  'streak_current' => 8,  'streak_max' => 34],
            ['title' => 'Méditation',        'icon' => 'sparkles',       'color' => '#f59e0b', 'frequency' => [1,2,3,4,5,6,0],'unit' => 'min',    'target_count' => 10, 'streak_current' => 3,  'streak_max' => 21],
            ['title' => 'Réviser du code',   'icon' => 'code-bracket',   'color' => '#6366f1', 'frequency' => [1,2,3,4,5],     'unit' => 'min',    'target_count' => 30, 'streak_current' => 15, 'streak_max' => 15],
        ];

        foreach ($habitData as $data) {
            $habit = Habit::create(array_merge($data, ['user_id' => $user->id]));

            // Logs des 7 derniers jours
            for ($d = 0; $d < 7; $d++) {
                $logDate = now()->subDays($d)->toDateString();
                $dayOfWeek = (int) now()->subDays($d)->format('w');

                if (in_array($dayOfWeek, $habit->frequency, true)) {
                    HabitLog::create([
                        'habit_id'    => $habit->id,
                        'logged_date' => $logDate,
                        'status'      => $d === 2 ? 'missed' : 'done',
                        'count'       => $habit->target_count,
                    ]);
                }
            }
        }

        // Objectifs
        Objective::create([
            'user_id'             => $user->id,
            'title'               => 'Maîtriser Laravel & Livewire',
            'description'         => 'Devenir un développeur Laravel compétent pour le marché du travail',
            'timeframe'           => 'yearly',
            'start_date'          => '2026-01-01',
            'end_date'            => '2026-12-31',
            'progress_percentage' => 45,
            'status'              => 'active',
            'metric_type'         => 'percentage',
            'metric_target'       => 100,
            'metric_current'      => 45,
        ]);

        Objective::create([
            'user_id'             => $user->id,
            'title'               => 'Finir le cours Laracasts',
            'description'         => 'Terminer la série Laravel From Scratch',
            'timeframe'           => 'monthly',
            'start_date'          => '2026-06-01',
            'end_date'            => '2026-06-30',
            'progress_percentage' => 70,
            'status'              => 'active',
            'metric_type'         => 'count',
            'metric_target'       => 40,
            'metric_current'      => 28,
        ]);

        // DailyLogs des 14 derniers jours
        for ($i = 1; $i <= 14; $i++) {
            DailyLog::create([
                'user_id'               => $user->id,
                'date'                  => now()->subDays($i)->toDateString(),
                'calculated_score'      => round(12 + ($i % 5) * 1.5, 2),
                'mood'                  => ['excellent', 'good', 'neutral', 'good', 'excellent'][$i % 5],
                'energy_morning'        => ['medium', 'high', 'low', 'high', 'medium'][$i % 5],
                'tasks_total'           => 6,
                'tasks_completed'       => 3 + ($i % 3),
                'tasks_critical_total'  => 2,
                'tasks_critical_done'   => $i % 3 > 0 ? 2 : 1,
                'time_scheduled'        => 390,
                'time_completed'        => 270 + ($i % 4) * 30,
                'xp_gained_today'       => 120 + ($i % 5) * 20,
            ]);
        }
    }
}