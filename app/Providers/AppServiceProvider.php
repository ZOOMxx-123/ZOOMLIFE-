<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\HabitLog;
use App\Models\Task;
use App\Observers\HabitLogObserver;
use App\Observers\TaskObserver;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use App\Events\TaskCompleted;
use App\Events\LevelUp;
use App\Listeners\AwardXpOnTaskComplete;
use App\Listeners\CheckBadgesOnXpGain;
use App\Listeners\RecalculateDailyScore;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Observers
        Task::observe(TaskObserver::class);
        HabitLog::observe(HabitLogObserver::class);

        // Events → Listeners
        Event::listen(TaskCompleted::class, AwardXpOnTaskComplete::class);
        Event::listen(TaskCompleted::class, RecalculateDailyScore::class);
        Event::listen(TaskCompleted::class, CheckBadgesOnXpGain::class);
        Event::listen(LevelUp::class, CheckBadgesOnXpGain::class);
    }
}