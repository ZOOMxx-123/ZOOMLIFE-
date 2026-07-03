<?php
declare(strict_types=1);
namespace App\Domain\Gamification\Services;
use App\Domain\Gamification\DTOs\XpAwardData;
use App\Models\DailyLog;
use App\Models\User;
final class XpService
{
    public function __construct(
        private readonly LevelService $levelService,
    ) {}

    public function award(XpAwardData $data): void
    {
        $user      = User::findOrFail($data->userId);
        $user->xp += $data->amount;
        $user->save();
        $dailyLog = DailyLog::firstOrCreate(
            ['user_id' => $data->userId, 'date' => today()->toDateString()],
            ['energy_morning' => $user->energy_level]
        );
        $dailyLog->increment('xp_gained_today', $data->amount);
        $this->levelService->checkAndLevelUp($user->fresh());
    }

    public function xpForPriority(string $priority): int
    {
        return match ($priority) {
            'critical' => 50,
            'high'     => 30,
            'medium'   => 20,
            'low'      => 10,
            default    => 10,
        };
    }
}