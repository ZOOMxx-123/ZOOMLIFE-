<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Gamification\Services\BadgeService;
use App\Events\LevelUp;
use App\Events\TaskCompleted;

class CheckBadgesOnXpGain
{
    public function __construct(
        private readonly BadgeService $badgeService,
    ) {}

    public function handle(TaskCompleted|LevelUp $event): void
    {
        $user = match (true) {
            $event instanceof TaskCompleted => $event->task->user,
            $event instanceof LevelUp       => $event->user,
        };

        $this->badgeService->checkAndAward($user);
    }
}