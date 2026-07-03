<?php
declare(strict_types=1);
namespace App\Domain\Overload\Services;
use App\Models\Task;
use App\Models\User;
final class OverloadDetector
{
    private const LIMITS = ['high' => 600, 'medium' => 420, 'low' => 240];

    public function detect(User $user, string $date): array
    {
        $energy       = $user->energy_level;
        $limit        = self::LIMITS[$energy] ?? self::LIMITS['medium'];
        $totalMinutes = Task::where('user_id', $user->id)
            ->where('scheduled_date', $date)
            ->whereNotIn('status', ['completed', 'skipped'])
            ->sum('estimated_duration');
        return [
            'is_overloaded'   => $totalMinutes > $limit,
            'total_minutes'   => $totalMinutes,
            'limit_minutes'   => $limit,
            'energy_level'    => $energy,
            'excess_minutes'  => max(0, $totalMinutes - $limit),
            'total_formatted' => $this->formatMinutes((int) $totalMinutes),
            'limit_formatted' => $this->formatMinutes($limit),
        ];
    }

    public function deferNonCritical(User $user, string $date): int
    {
        $tomorrow = now()->parse($date)->addDay()->toDateString();
        $deferred = Task::where('user_id', $user->id)
            ->where('scheduled_date', $date)
            ->whereIn('priority', ['low', 'medium'])
            ->whereNotIn('status', ['completed', 'skipped'])
            ->get();
        foreach ($deferred as $task) {
            $task->update(['scheduled_date' => $tomorrow]);
        }
        return $deferred->count();
    }

    private function formatMinutes(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        return $m > 0 ? "{$h}h" . str_pad((string) $m, 2, '0', STR_PAD_LEFT) : "{$h}h";
    }
}