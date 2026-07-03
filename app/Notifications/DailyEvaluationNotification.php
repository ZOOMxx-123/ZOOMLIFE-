<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DailyEvaluationNotification extends Notification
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
            'type'    => 'daily_evaluation',
            'icon'    => 'pencil-square',
            'color'   => 'emerald',
            'title'   => '📝 Bilan du jour',
            'message' => "C'est l'heure de remplir ton bilan de journée !",
            'url'     => route('journal.index'),
        ];
    }
}