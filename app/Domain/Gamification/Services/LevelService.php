<?php
declare(strict_types=1);
namespace App\Domain\Gamification\Services;
use App\Events\LevelUp;
use App\Models\User;
final class LevelService
{
    public function xpRequiredForLevel(int $level): int
    {
        return $level * 150;
    }

    public function checkAndLevelUp(User $user): bool
    {
        $leveled = false;
        while ($user->xp >= $this->xpRequiredForLevel($user->level)) {
            $user->level += 1;
            $leveled = true;
        }
        if ($leveled) {
            $user->save();
            event(new LevelUp($user));
        }
        return $leveled;
    }

    public function getProgressToNextLevel(User $user): array
    {
        $required   = $this->xpRequiredForLevel($user->level);
        $previous   = $this->xpRequiredForLevel($user->level - 1);
        $current    = $user->xp - $previous;
        $needed     = $required - $previous;
        $percentage = $needed > 0 ? min(100, round(($current / $needed) * 100, 1)) : 100;
        return [
            'current_xp'    => $user->xp,
            'required_xp'   => $required,
            'progress_xp'   => $current,
            'needed_xp'     => $needed,
            'percentage'    => $percentage,
            'current_level' => $user->level,
            'next_level'    => $user->level + 1,
        ];
    }
}