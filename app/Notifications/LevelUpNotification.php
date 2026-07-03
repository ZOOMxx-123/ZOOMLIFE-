<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LevelUpNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly User $user,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'    => 'level_up',
            'icon'    => 'sparkles',
            'color'   => 'amber',
            'title'   => '🎉 Niveau supérieur !',
            'message' => "Félicitations ! Tu as atteint le niveau {$this->user->level} !",
            'level'   => $this->user->level,
            'url'     => route('dashboard'),
        ];
    }
}