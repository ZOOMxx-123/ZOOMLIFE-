<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\TaskReminderNotification;
use Illuminate\Console\Command;

class SendTaskReminders extends Command
{
    protected $signature   = 'tasks:send-reminders';
    protected $description = 'Envoie les rappels 15 minutes avant le début d\'une tâche';

    public function handle(): int
    {
        $targetTime = now()->addMinutes(15);
        $windowStart = $targetTime->format('H:i:00');
        $windowEnd   = $targetTime->addMinute()->format('H:i:59');

        $tasks = Task::with('user')
            ->whereDate('scheduled_date', today())
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('start_time', [$windowStart, $windowEnd])
            ->get();

        foreach ($tasks as $task) {
            $task->user->notify(new TaskReminderNotification($task));
        }

        $this->info("✅ {$tasks->count()} rappels envoyés.");

        return self::SUCCESS;
    }
}