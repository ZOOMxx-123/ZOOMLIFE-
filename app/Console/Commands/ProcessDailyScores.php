<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Scoring\DTOs\DailyLogData;
use App\Domain\Scoring\Services\DailyScoreCalculator;
use App\Models\DailyLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class ProcessDailyScores extends Command
{
    protected $signature   = 'scores:process-daily {date? : Date au format Y-m-d}';
    protected $description = 'Calcule et enregistre les scores de fin de journée pour tous les utilisateurs';

    public function __construct(
        private readonly DailyScoreCalculator $calculator,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $date = $this->argument('date') ?? now()->toDateString();

        $this->info("Traitement des scores pour le {$date}...");

        User::chunk(100, function ($users) use ($date) {
            foreach ($users as $user) {
                $this->processUser($user, $date);
            }
        });

        $this->info('✅ Scores traités avec succès.');

        return self::SUCCESS;
    }

    private function processUser(User $user, string $date): void
    {
        $tasks = Task::where('user_id', $user->id)
            ->where('scheduled_date', $date)
            ->get();

        if ($tasks->isEmpty()) return;

        $data = DailyLogData::fromArray([
            'user_id'                => $user->id,
            'date'                   => $date,
            'tasks_total'            => $tasks->count(),
            'tasks_completed'        => $tasks->where('status', 'completed')->count(),
            'tasks_critical_total'   => $tasks->where('priority', 'critical')->count(),
            'tasks_critical_done'    => $tasks->where('priority', 'critical')->where('status', 'completed')->count(),
            'tasks_skipped_critical' => $tasks->where('priority', 'critical')->where('status', 'skipped')->count(),
            'tasks_on_time'          => $tasks->where('status', 'completed')->whereNotNull('completed_at')->count(),
            'tasks_with_time'        => $tasks->whereNotNull('start_time')->count(),
            'time_scheduled'         => (int) $tasks->sum('estimated_duration'),
            'time_completed'         => (int) $tasks->where('status', 'completed')->sum('actual_duration'),
            'energy_morning'         => $user->energy_level,
        ]);

        $result = $this->calculator->calculate($data);

        DailyLog::updateOrCreate(
            ['user_id' => $user->id, 'date' => $date],
            ['calculated_score' => $result->finalScore,
             'tasks_total'      => $data->tasksTotal,
             'tasks_completed'  => $data->tasksCompleted,
            ]
        );
    }
}