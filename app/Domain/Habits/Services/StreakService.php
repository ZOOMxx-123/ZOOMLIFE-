<?php
declare(strict_types=1);
namespace App\Domain\Habits\Services;
use App\Models\Habit;
use App\Models\HabitLog;
final class StreakService
{
    public function recalculate(Habit $habit): void
    {
        $today     = now()->toDateString();
        $dayOfWeek = (int) now()->format('w');
        if (!in_array($dayOfWeek, $habit->frequency, true)) return;
        $log = HabitLog::where('habit_id', $habit->id)
            ->where('logged_date', $today)->first();
        if ($log && $log->status === 'done') {
            $habit->streak_current += 1;
            if ($habit->streak_current > $habit->streak_max) {
                $habit->streak_max = $habit->streak_current;
            }
        } else {
            $habit->streak_current = 0;
        }
        $habit->save();
    }

    public function resetMissed(Habit $habit): void
    {
        $today     = now()->toDateString();
        $dayOfWeek = (int) now()->format('w');
        if (!in_array($dayOfWeek, $habit->frequency, true)) return;
        $log = HabitLog::where('habit_id', $habit->id)
            ->where('logged_date', $today)->first();
        if (!$log || $log->status === 'missed') {
            $habit->streak_current = 0;
            $habit->save();
        }
    }
}