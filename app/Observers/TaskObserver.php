<?php

declare(strict_types=1);

namespace App\Observers;

use App\Events\TaskCompleted;
use App\Models\Task;

class TaskObserver
{
    public function updated(Task $task): void
    {
        if ($task->wasChanged('status') && $task->status === 'completed') {
            event(new TaskCompleted($task));
        }
    }
}