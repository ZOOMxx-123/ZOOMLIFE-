<?php
declare(strict_types=1);
namespace App\Domain\Habits\Services;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Support\Collection;
final class HabitService
{
    public function __construct(
        private readonly StreakService $streakService,
    ) {}

    public function logHabit(Habit $habit, string $date, string $status = 'done', int $count = 1, ?string $note = null): HabitLog
    {
        $log = HabitLog::updateOrCreate(
            ['habit_id' => $habit->id, 'logged_date' => $date],
            ['status' => $status, 'count' => $count, 'note' => $note],
        );
        $this->streakService->recalculate($habit);
        return $log;
    }

    public function getWeekGrid(User $user): Collection
    {
        $startOfWeek = now()->startOfWeek();
        return $user->habits()->active()->get()->map(function (Habit $habit) use ($startOfWeek) {
            $days = [];
            for ($i = 0; $i < 7; $i++) {
                $date      = $startOfWeek->copy()->addDays($i);
                $dayOfWeek = (int) $date->format('w');
                $scheduled = in_array($dayOfWeek, $habit->frequency, true);
                $log = $scheduled
                    ? HabitLog::where('habit_id', $habit->id)
                        ->where('logged_date', $date->toDateString())->first()
                    : null;
                $days[] = [
                    'date'      => $date->toDateString(),
                    'scheduled' => $scheduled,
                    'status'    => $log?->status ?? ($scheduled ? 'pending' : 'off'),
                    'count'     => $log?->count ?? 0,
                ];
            }
            return ['habit' => $habit, 'days' => $days];
        });
    }
}