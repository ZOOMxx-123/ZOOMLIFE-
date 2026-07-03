<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Habit;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StreakDangerNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Habit $habit,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'     => 'streak_danger',
            'icon'     => 'fire',
            'color'    => 'rose',
            'title'    => '🔥 Streak en danger !',
            'message'  => "Valide \"{$this->habit->title}\" avant minuit pour garder ton streak de {$this->habit->streak_current} jours !",
            'habit_id' => $this->habit->id,
            'url'      => route('habits.index'),
        ];
    }
}