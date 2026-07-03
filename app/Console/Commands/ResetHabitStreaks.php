<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Habits\Services\StreakService;
use App\Models\Habit;
use Illuminate\Console\Command;

class ResetHabitStreaks extends Command
{
    protected $signature   = 'habits:reset-streaks';
    protected $description = 'Réinitialise les streaks des habitudes non complétées à 23h59';

    public function __construct(
        private readonly StreakService $streakService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Vérification des streaks...');

        Habit::where('is_active', true)
            ->chunk(100, function ($habits) {
                foreach ($habits as $habit) {
                    $this->streakService->resetMissed($habit);
                }
            });

        $this->info('✅ Streaks mis à jour.');

        return self::SUCCESS;
    }
}