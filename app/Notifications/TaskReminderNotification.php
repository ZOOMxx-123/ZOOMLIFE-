<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Task $task,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'task_reminder',
            'icon'       => 'clock',
            'color'      => 'indigo',
            'title'      => 'Rappel de tâche',
            'message'    => "Dans 15 min : {$this->task->title}",
            'task_id'    => $this->task->id,
            'start_time' => $this->task->start_time,
            'url'        => route('planning.index'),
        ];
    }
}