<?php

declare(strict_types=1);

namespace App\Observers;

use App\Domain\Habits\Services\StreakService;
use App\Models\HabitLog;

class HabitLogObserver
{
    public function __construct(
        private readonly StreakService $streakService,
    ) {}

    public function created(HabitLog $log): void
    {
        $this->streakService->recalculate($log->habit);
    }

    public function updated(HabitLog $log): void
    {
        $this->streakService->recalculate($log->habit);
    }
}