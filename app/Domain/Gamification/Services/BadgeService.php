<?php
declare(strict_types=1);
namespace App\Domain\Gamification\Services;
use App\Events\BadgeEarned;
use App\Models\Badge;
use App\Models\User;
final class BadgeService
{
    public function checkAndAward(User $user): void
    {
        $badges = Badge::all();
        foreach ($badges as $badge) {
            if ($user->badges()->where('badge_id', $badge->id)->exists()) continue;
            if ($this->meetsCondition($user, $badge->condition)) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
                event(new BadgeEarned($user, $badge));
            }
        }
    }

    private function meetsCondition(User $user, array $condition): bool
    {
        return match ($condition['type']) {
            'tasks_completed'      => $user->tasks()->where('status', 'completed')->count() >= $condition['threshold'],
            'perfect_week'         => $this->perfectWeekStreak($user) >= $condition['threshold'],
            'habit_streak'         => ($user->habits()->max('streak_max') ?? 0) >= $condition['threshold'],
            'level_reached'        => $user->level >= $condition['threshold'],
            'perfect_score_streak' => $this->perfectScoreStreak($user) >= $condition['threshold'],
            'objectives_achieved'  => $user->objectives()->where('status', 'achieved')->count() >= $condition['threshold'],
            default                => false,
        };
    }

    private function perfectWeekStreak(User $user): int
    {
        $streak = 0;
        for ($i = 0; $i < 30; $i++) {
            $log = $user->dailyLogs()->where('date', now()->subDays($i)->toDateString())->first();
            if ($log && $log->tasks_total > 0 && $log->tasks_completed === $log->tasks_total) $streak++;
            else break;
        }
        return $streak;
    }

    private function perfectScoreStreak(User $user): int
    {
        $streak = 0;
        for ($i = 0; $i < 30; $i++) {
            $log = $user->dailyLogs()->where('date', now()->subDays($i)->toDateString())->first();
            if ($log && $log->final_score >= 20) $streak++;
            else break;
        }
        return $streak;
    }
}