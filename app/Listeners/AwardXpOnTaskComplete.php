<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Gamification\DTOs\XpAwardData;
use App\Domain\Gamification\Services\XpService;
use App\Events\TaskCompleted;
use Illuminate\Support\Facades\Log;

class AwardXpOnTaskComplete
{
    public function __construct(
        private readonly XpService $xpService,
    ) {}

    public function handle(TaskCompleted $event): void
    {
        try {
            $task = $event->task;

            $this->xpService->award(new XpAwardData(
                userId: $task->user_id,
                amount: $task->xp_value,
                reason: 'Tache completee : ' . $task->title,
                taskId: $task->id,
            ));
        } catch (\Throwable $e) {
            Log::error('XP award failed: ' . $e->getMessage());
        }
    }
}