<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Scoring\DTOs\DailyLogData;
use App\Domain\Scoring\Services\DailyScoreCalculator;
use App\Events\TaskCompleted;
use App\Models\DailyLog;
use App\Models\Task;

class RecalculateDailyScore
{
    public function __construct(
        private readonly DailyScoreCalculator $calculator,
    ) {}

    public function handle(TaskCompleted $event): void
    {
        $task   = $event->task;
        $userId = $task->user_id;
        $date   = $task->scheduled_date->toDateString();

        $tasks = Task::where('user_id', $userId)
            ->where('scheduled_date', $date)
            ->get();

        $tasksTotal           = $tasks->count();
        $tasksCompleted       = $tasks->where('status', 'completed')->count();
        $tasksCriticalTotal   = $tasks->where('priority', 'critical')->count();
        $tasksCriticalDone    = $tasks->where('priority', 'critical')->where('status', 'completed')->count();
        $tasksSkippedCritical = $tasks->where('priority', 'critical')->where('status', 'skipped')->count();
        $tasksWithTime        = $tasks->whereNotNull('start_time')->count();
        $tasksOnTime          = $tasks->where('status', 'completed')->whereNotNull('completed_at')->count();
        $timeScheduled        = (int) $tasks->sum('estimated_duration');
        $timeCompleted        = (int) $tasks->where('status', 'completed')->sum('actual_duration');

        $data = DailyLogData::fromArray([
            'user_id'               => $userId,
            'date'                  => $date,
            'tasks_total'           => $tasksTotal,
            'tasks_completed'       => $tasksCompleted,
            'tasks_critical_total'  => $tasksCriticalTotal,
            'tasks_critical_done'   => $tasksCriticalDone,
            'tasks_skipped_critical'=> $tasksSkippedCritical,
            'tasks_on_time'         => $tasksOnTime,
            'tasks_with_time'       => $tasksWithTime,
            'time_scheduled'        => $timeScheduled,
            'time_completed'        => $timeCompleted,
        ]);

        $result = $this->calculator->calculate($data);

        DailyLog::updateOrCreate(
            ['user_id' => $userId, 'date' => $date],
            [
                'calculated_score'      => $result->finalScore,
                'tasks_total'           => $tasksTotal,
                'tasks_completed'       => $tasksCompleted,
                'tasks_critical_total'  => $tasksCriticalTotal,
                'tasks_critical_done'   => $tasksCriticalDone,
                'time_scheduled'        => $timeScheduled,
                'time_completed'        => $timeCompleted,
            ]
        );
    }
}