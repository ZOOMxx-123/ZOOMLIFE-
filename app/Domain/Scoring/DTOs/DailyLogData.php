<?php
declare(strict_types=1);
namespace App\Domain\Scoring\DTOs;
final class DailyLogData
{
    public function __construct(
        public readonly int    $userId,
        public readonly string $date,
        public readonly int    $tasksTotal,
        public readonly int    $tasksCompleted,
        public readonly int    $tasksCriticalTotal,
        public readonly int    $tasksCriticalDone,
        public readonly int    $tasksSkippedCritical,
        public readonly int    $tasksOnTime,
        public readonly int    $tasksWithTime,
        public readonly int    $timeScheduled,
        public readonly int    $timeCompleted,
        public readonly string $energyMorning = 'medium',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId:               $data['user_id'],
            date:                 $data['date'],
            tasksTotal:           $data['tasks_total'] ?? 0,
            tasksCompleted:       $data['tasks_completed'] ?? 0,
            tasksCriticalTotal:   $data['tasks_critical_total'] ?? 0,
            tasksCriticalDone:    $data['tasks_critical_done'] ?? 0,
            tasksSkippedCritical: $data['tasks_skipped_critical'] ?? 0,
            tasksOnTime:          $data['tasks_on_time'] ?? 0,
            tasksWithTime:        $data['tasks_with_time'] ?? 0,
            timeScheduled:        $data['time_scheduled'] ?? 0,
            timeCompleted:        $data['time_completed'] ?? 0,
            energyMorning:        $data['energy_morning'] ?? 'medium',
        );
    }
}