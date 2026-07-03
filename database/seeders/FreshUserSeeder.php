<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DailyLog;
use App\Models\EnergyLog;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\Objective;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FreshUserSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────
        // UTILISATEUR
        // ─────────────────────────────────────────
        $user = User::updateOrCreate(
            ['email' => 'demo@zoomlife.app'],
            [
                'uuid'             => Str::uuid()->toString(),
                'name'             => 'ZoomUser',
                'password'         => Hash::make('password'),
                'timezone'         => 'Africa/Casablanca',
                'locale'           => 'fr',
                'daily_goal_score' => 15,
                'energy_level'     => 'medium',
                'level'            => 4,
                'xp'               => 780,
                'theme_preference' => 'dark',
                'onboarding_done'  => true,
            ]
        );

        // ─────────────────────────────────────────
        // CATEGORIES
        // ─────────────────────────────────────────
        $cats = [
            ['name' => 'Travail',   'icon' => '💼', 'color' => '#6366f1', 'is_system' => true],
            ['name' => 'Etudes',    'icon' => '📚', 'color' => '#38bdf8', 'is_system' => true],
            ['name' => 'Sante',     'icon' => '❤️',  'color' => '#f43f5e', 'is_system' => true],
            ['name' => 'Sport',     'icon' => '⚡',  'color' => '#10b981', 'is_system' => true],
            ['name' => 'Famille',   'icon' => '🏠',  'color' => '#f59e0b', 'is_system' => true],
            ['name' => 'Perso',     'icon' => '🌱',  'color' => '#a78bfa', 'is_system' => false],
        ];

        $categories = [];
        foreach ($cats as $cat) {
            $c = Category::updateOrCreate(
                ['user_id' => $user->id, 'slug' => Str::slug($cat['name'])],
                array_merge($cat, ['user_id' => $user->id])
            );
            $categories[$cat['name']] = $c;
        }

        // ─────────────────────────────────────────
        // HABITUDES
        // ─────────────────────────────────────────
        $habitsData = [
            [
                'title'         => 'Boire 2L eau',
                'icon'          => '💧',
                'color'         => '#38bdf8',
                'frequency'     => [0, 1, 2, 3, 4, 5, 6],
                'target_count'  => 8,
                'unit'          => 'verres',
                'streak_current'=> 9,
                'streak_max'    => 14,
            ],
            [
                'title'         => 'Lire 30 minutes',
                'icon'          => '📖',
                'color'         => '#a78bfa',
                'frequency'     => [1, 2, 3, 4, 5],
                'target_count'  => 1,
                'unit'          => 'session',
                'streak_current'=> 4,
                'streak_max'    => 12,
            ],
            [
                'title'         => 'Sport matin',
                'icon'          => '🏃',
                'color'         => '#10b981',
                'frequency'     => [1, 3, 5],
                'target_count'  => 1,
                'unit'          => 'session',
                'streak_current'=> 3,
                'streak_max'    => 21,
            ],
            [
                'title'         => 'Meditation',
                'icon'          => '🧘',
                'color'         => '#f59e0b',
                'frequency'     => [1, 2, 3, 4, 5, 6, 0],
                'target_count'  => 10,
                'unit'          => 'minutes',
                'streak_current'=> 6,
                'streak_max'    => 6,
            ],
            [
                'title'         => 'Reviser du code',
                'icon'          => '💻',
                'color'         => '#6366f1',
                'frequency'     => [1, 2, 3, 4, 5],
                'target_count'  => 30,
                'unit'          => 'minutes',
                'streak_current'=> 7,
                'streak_max'    => 7,
            ],
        ];

        $habits = [];
        foreach ($habitsData as $hData) {
            $h = Habit::create(array_merge($hData, ['user_id' => $user->id]));
            $habits[] = $h;
        }

        // Logs habitudes sur 14 jours
        for ($i = 0; $i < 14; $i++) {
            $logDate   = now()->subDays($i)->toDateString();
            $dayOfWeek = (int) now()->subDays($i)->format('w');

            foreach ($habits as $habit) {
                if (!in_array($dayOfWeek, $habit->frequency, true)) continue;

                // Simulation realiste : quelques ratees
                $missed = ($i === 2 && $habit->title === 'Lire 30 minutes')
                       || ($i === 5 && $habit->title === 'Sport matin')
                       || ($i === 8 && $habit->title === 'Meditation');

                HabitLog::updateOrCreate(
                    ['habit_id' => $habit->id, 'logged_date' => $logDate],
                    [
                        'status' => $missed ? 'missed' : 'done',
                        'count'  => $missed ? 0 : $habit->target_count,
                    ]
                );
            }
        }

        // ─────────────────────────────────────────
        // TACHES — Aujourd'hui
        // ─────────────────────────────────────────
        $today = now()->toDateString();

        $todayTasks = [
            [
                'title'              => 'Terminer le module authentification',
                'priority'           => 'critical',
                'type'               => 'obligation',
                'category'           => 'Etudes',
                'start_time'         => '09:00',
                'end_time'           => '11:00',
                'estimated_duration' => 120,
                'status'             => 'pending',
                'description'        => 'Finir le systeme de login et register avec Breeze',
            ],
            [
                'title'              => 'Revue du code du projet',
                'priority'           => 'high',
                'type'               => 'priority',
                'category'           => 'Travail',
                'start_time'         => '11:00',
                'end_time'           => '12:00',
                'estimated_duration' => 60,
                'status'             => 'pending',
                'description'        => 'Relire et commenter le code de la semaine',
            ],
            [
                'title'              => 'Seance de sport 30min',
                'priority'           => 'medium',
                'type'               => 'wellness',
                'category'           => 'Sport',
                'start_time'         => '07:00',
                'end_time'           => '07:30',
                'estimated_duration' => 30,
                'status'             => 'completed',
                'description'        => null,
            ],
            [
                'title'              => 'Appel avec maman',
                'priority'           => 'medium',
                'type'               => 'obligation',
                'category'           => 'Famille',
                'start_time'         => '20:00',
                'end_time'           => '20:30',
                'estimated_duration' => 30,
                'status'             => 'pending',
                'description'        => null,
            ],
            [
                'title'              => 'Lire documentation Laravel 11',
                'priority'           => 'medium',
                'type'               => 'priority',
                'category'           => 'Etudes',
                'start_time'         => '14:00',
                'end_time'           => '15:00',
                'estimated_duration' => 60,
                'status'             => 'pending',
                'description'        => 'Se concentrer sur les nouveautes de Laravel 11',
            ],
            [
                'title'              => 'Preparer la presentation PFE',
                'priority'           => 'high',
                'type'               => 'obligation',
                'category'           => 'Etudes',
                'start_time'         => '15:00',
                'end_time'           => '17:00',
                'estimated_duration' => 120,
                'status'             => 'in_progress',
                'description'        => 'Slides et script de presentation',
            ],
            [
                'title'              => 'Meditation du matin',
                'priority'           => 'low',
                'type'               => 'routine',
                'category'           => 'Sante',
                'start_time'         => '06:30',
                'end_time'           => '06:45',
                'estimated_duration' => 15,
                'status'             => 'completed',
                'description'        => null,
            ],
            [
                'title'              => 'Boire 8 verres d eau',
                'priority'           => 'low',
                'type'               => 'routine',
                'category'           => 'Sante',
                'start_time'         => null,
                'end_time'           => null,
                'estimated_duration' => null,
                'status'             => 'pending',
                'description'        => null,
            ],
        ];

        foreach ($todayTasks as $pos => $t) {
            Task::create([
                'uuid'               => Str::uuid()->toString(),
                'user_id'            => $user->id,
                'category_id'        => $categories[$t['category']]->id,
                'title'              => $t['title'],
                'description'        => $t['description'],
                'priority'           => $t['priority'],
                'type'               => $t['type'],
                'status'             => $t['status'],
                'scheduled_date'     => $today,
                'start_time'         => $t['start_time'],
                'end_time'           => $t['end_time'],
                'estimated_duration' => $t['estimated_duration'],
                'actual_duration'    => $t['status'] === 'completed' ? $t['estimated_duration'] : null,
                'xp_earned'          => $t['status'] === 'completed' ? match($t['priority']) {
                    'critical' => 50, 'high' => 30, 'medium' => 20, default => 10
                } : 0,
                'completed_at'       => $t['status'] === 'completed' ? now() : null,
                'position'           => $pos,
            ]);
        }

        // ─────────────────────────────────────────
        // TACHES — 14 derniers jours
        // ─────────────────────────────────────────
        $pastTaskTemplates = [
            ['title' => 'Reviser architecture MVC', 'priority' => 'critical', 'category' => 'Etudes',  'estimated_duration' => 90],
            ['title' => 'Implementer les migrations', 'priority' => 'high',    'category' => 'Etudes',  'estimated_duration' => 60],
            ['title' => 'Reunion equipe',            'priority' => 'high',    'category' => 'Travail', 'estimated_duration' => 60],
            ['title' => 'Sport cardio 30min',        'priority' => 'medium',  'category' => 'Sport',   'estimated_duration' => 30],
            ['title' => 'Lecture technique',         'priority' => 'medium',  'category' => 'Etudes',  'estimated_duration' => 45],
            ['title' => 'Correction bugs',           'priority' => 'high',    'category' => 'Travail', 'estimated_duration' => 90],
            ['title' => 'Meditation',                'priority' => 'low',     'category' => 'Sante',   'estimated_duration' => 15],
        ];

        for ($i = 1; $i <= 14; $i++) {
            $date           = now()->subDays($i)->toDateString();
            $tasksForDay    = array_slice($pastTaskTemplates, 0, rand(4, 6));
            $completionRate = match(true) {
                $i <= 3  => 0.9,
                $i <= 7  => 0.75,
                default  => 0.65,
            };

            $tasksTotal         = count($tasksForDay);
            $tasksCompleted     = 0;
            $tasksCriticalTotal = 0;
            $tasksCriticalDone  = 0;
            $timeScheduled      = 0;
            $timeCompleted      = 0;
            $xpDay              = 0;

            foreach ($tasksForDay as $pos => $t) {
                $isCompleted = (rand(1, 100) / 100) <= $completionRate;

                Task::create([
                    'uuid'               => Str::uuid()->toString(),
                    'user_id'            => $user->id,
                    'category_id'        => $categories[$t['category']]->id,
                    'title'              => $t['title'],
                    'priority'           => $t['priority'],
                    'type'               => 'obligation',
                    'status'             => $isCompleted ? 'completed' : 'skipped',
                    'scheduled_date'     => $date,
                    'start_time'         => '0' . (8 + $pos) . ':00',
                    'estimated_duration' => $t['estimated_duration'],
                    'actual_duration'    => $isCompleted ? $t['estimated_duration'] : null,
                    'xp_earned'          => $isCompleted ? match($t['priority']) {
                        'critical' => 50, 'high' => 30, 'medium' => 20, default => 10
                    } : 0,
                    'completed_at'       => $isCompleted ? Carbon::parse($date)->addHours(8 + $pos) : null,
                    'position'           => $pos,
                ]);

                if ($isCompleted) {
                    $tasksCompleted++;
                    $timeCompleted += $t['estimated_duration'];
                    $xpDay += match($t['priority']) {
                        'critical' => 50, 'high' => 30, 'medium' => 20, default => 10
                    };
                }
                if ($t['priority'] === 'critical') {
                    $tasksCriticalTotal++;
                    if ($isCompleted) $tasksCriticalDone++;
                }
                $timeScheduled += $t['estimated_duration'];
            }

            // Score calcule
            $scoreCompletion = $tasksTotal > 0 ? ($tasksCompleted / $tasksTotal) * 0.5 * 20 : 0;
            $scoreCritical   = $tasksCriticalTotal > 0 ? ($tasksCriticalDone / $tasksCriticalTotal) * 0.25 * 20 : 5;
            $scoreTime       = 0.25 * 20;
            $bonus           = $tasksCompleted === $tasksTotal && $tasksTotal > 0 ? 2 : 0;
            $finalScore      = min(20, round($scoreCompletion + $scoreCritical + $scoreTime + $bonus, 2));

            // Moods varies
            $moods     = ['excellent', 'good', 'good', 'neutral', 'good', 'excellent', 'neutral'];
            $energies  = ['high', 'medium', 'medium', 'high', 'low', 'medium', 'high'];

            DailyLog::updateOrCreate(
                ['user_id' => $user->id, 'date' => $date],
                [
                    'calculated_score'      => $finalScore,
                    'mood'                  => $moods[$i % 7],
                    'energy_morning'        => $energies[$i % 7],
                    'tasks_total'           => $tasksTotal,
                    'tasks_completed'       => $tasksCompleted,
                    'tasks_critical_total'  => $tasksCriticalTotal,
                    'tasks_critical_done'   => $tasksCriticalDone,
                    'time_scheduled'        => $timeScheduled,
                    'time_completed'        => $timeCompleted,
                    'journal_positive'      => $i <= 5 ? $this->journalPositive($i) : null,
                    'journal_improvement'   => $i <= 5 ? $this->journalImprovement($i) : null,
                    'journal_feeling'       => $i <= 3 ? $this->journalFeeling($i) : null,
                    'xp_gained_today'       => $xpDay,
                ]
            );

            // Energie du jour
            EnergyLog::updateOrCreate(
                ['user_id' => $user->id, 'logged_date' => $date],
                ['level' => $energies[$i % 7]]
            );
        }

        // Energie aujourd'hui
        EnergyLog::updateOrCreate(
            ['user_id' => $user->id, 'logged_date' => $today],
            ['level' => 'medium']
        );

        // ─────────────────────────────────────────
        // OBJECTIFS
        // ─────────────────────────────────────────
        $objAnnuel = Objective::create([
            'user_id'             => $user->id,
            'title'               => 'Maitriser le developpement Laravel',
            'description'         => 'Devenir un developpeur Laravel full-stack competent',
            'timeframe'           => 'yearly',
            'start_date'          => now()->startOfYear()->toDateString(),
            'end_date'            => now()->endOfYear()->toDateString(),
            'progress_percentage' => 42,
            'status'              => 'active',
            'metric_type'         => 'percentage',
            'metric_target'       => 100,
            'metric_current'      => 42,
        ]);

        $objMensuel = Objective::create([
            'user_id'               => $user->id,
            'parent_objective_id'   => $objAnnuel->id,
            'title'                 => 'Finir le projet ZOOMLIFE',
            'description'           => 'Completer toutes les fonctionnalites principales',
            'timeframe'             => 'monthly',
            'start_date'            => now()->startOfMonth()->toDateString(),
            'end_date'              => now()->endOfMonth()->toDateString(),
            'progress_percentage'   => 65,
            'status'                => 'active',
            'metric_type'           => 'percentage',
            'metric_target'         => 100,
            'metric_current'        => 65,
        ]);

        Objective::create([
            'user_id'               => $user->id,
            'parent_objective_id'   => $objMensuel->id,
            'title'                 => 'Implementer les composants Livewire',
            'description'           => 'Finir tous les widgets du dashboard',
            'timeframe'             => 'weekly',
            'start_date'            => now()->startOfWeek()->toDateString(),
            'end_date'              => now()->endOfWeek()->toDateString(),
            'progress_percentage'   => 80,
            'status'                => 'active',
            'metric_type'           => 'count',
            'metric_target'         => 10,
            'metric_current'        => 8,
        ]);

        Objective::create([
            'user_id'             => $user->id,
            'title'               => 'Lire 12 livres cette annee',
            'description'         => 'Techniques, developpement personnel et romans',
            'timeframe'           => 'yearly',
            'start_date'          => now()->startOfYear()->toDateString(),
            'end_date'            => now()->endOfYear()->toDateString(),
            'progress_percentage' => 33,
            'status'              => 'active',
            'metric_type'         => 'count',
            'metric_target'       => 12,
            'metric_current'      => 4,
        ]);

        // ─────────────────────────────────────────
        // DAILY LOG aujourd'hui
        // ─────────────────────────────────────────
        DailyLog::updateOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            [
                'calculated_score'     => 8.5,
                'energy_morning'       => 'medium',
                'tasks_total'          => count($todayTasks),
                'tasks_completed'      => 2,
                'tasks_critical_total' => 1,
                'tasks_critical_done'  => 0,
                'time_scheduled'       => 435,
                'time_completed'       => 45,
                'xp_gained_today'      => 30,
            ]
        );

        $this->command->info('Seeder termine ! Connexion : demo@zoomlife.app / password');
    }

    private function journalPositive(int $i): string
    {
        $entries = [
            'Bonne journee de travail, j ai avance sur le projet Laravel. Les migrations sont en place.',
            'J ai reussi a terminer le module des taches. Le systeme de scoring commence a prendre forme.',
            'Belle seance de sport ce matin. J ai aussi lu 40 pages de mon livre sur le clean code.',
            'Reunion productive avec l equipe. On a clarifie les priorites pour la semaine.',
            'J ai resolu un bug complexe sur les observers Eloquent. Tres satisfait du resultat.',
        ];
        return $entries[$i % count($entries)];
    }

    private function journalImprovement(int $i): string
    {
        $entries = [
            'Mieux gerer les distractions en debut d apres-midi. Couper les notifications.',
            'Commencer plus tot le matin pour avoir plus d energie sur les taches critiques.',
            'Faire des pauses plus regulieres. J ai travaille 3h d affile sans pause.',
            'Mieux estimer le temps des taches. J ai sous-estime plusieurs fois aujourd hui.',
            'Planifier la veille au soir pour etre plus efficace des le matin.',
        ];
        return $entries[$i % count($entries)];
    }

    private function journalFeeling(int $i): string
    {
        $entries = [
            'Je me sens bien, productif et motive. Le projet avance bien.',
            'Un peu fatigue mais satisfait de ce que j ai accompli.',
            'Tres energique aujourd hui, j ai eu une bonne nuit de sommeil.',
        ];
        return $entries[$i % count($entries)];
    }
}