<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('tasks:send-reminders')->everyFifteenMinutes();
Schedule::command('habits:reset-streaks')->dailyAt('23:59');
Schedule::command('scores:process-daily')->dailyAt('23:30');
Schedule::command('reports:generate-weekly')->weeklyOn(7, '08:00');