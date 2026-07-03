<?php
declare(strict_types=1);
namespace App\Domain\Tasks\Services;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Str;
final class TaskService
{
    public function create(User $user, array $data): Task
    {
        return Task::create(array_merge($data, [
            'uuid'    => Str::uuid()->toString(),
            'user_id' => $user->id,
        ]));
    }

    public function complete(Task $task): Task
    {
        $task->update([
            'status'       => 'completed',
            'completed_at' => now(),
            'xp_earned'    => $task->xp_value,
        ]);
        return $task->fresh();
    }

    public function duplicate(Task $task, string $targetDate): Task
    {
        return Task::create([
            'uuid'               => Str::uuid()->toString(),
            'user_id'            => $task->user_id,
            'category_id'        => $task->category_id,
            'title'              => $task->title . ' (copie)',
            'description'        => $task->description,
            'priority'           => $task->priority,
            'type'               => $task->type,
            'status'             => 'pending',
            'scheduled_date'     => $targetDate,
            'start_time'         => $task->start_time,
            'end_time'           => $task->end_time,
            'estimated_duration' => $task->estimated_duration,
            'position'           => $task->position,
        ]);
    }

    public function reschedule(Task $task, string $newDate): Task
    {
        $task->update(['scheduled_date' => $newDate]);
        return $task->fresh();
    }

    public function reorderForDate(User $user, string $date, array $orderedIds): void
    {
        foreach ($orderedIds as $position => $taskId) {
            Task::where('id', $taskId)
                ->where('user_id', $user->id)
                ->update(['position' => $position]);
        }
    }
}