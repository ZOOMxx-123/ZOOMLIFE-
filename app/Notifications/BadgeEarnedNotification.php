<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Badge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BadgeEarnedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Badge $badge,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'     => 'badge_earned',
            'icon'     => 'trophy',
            'color'    => 'amber',
            'title'    => '🏆 Badge débloqué !',
            'message'  => "Tu as obtenu le badge \"{$this->badge->name}\"",
            'badge_id' => $this->badge->id,
            'rarity'   => $this->badge->rarity,
            'url'      => route('dashboard'),
        ];
    }
}