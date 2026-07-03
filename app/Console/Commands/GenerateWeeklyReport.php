<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\DailyEvaluationNotification;
use Illuminate\Console\Command;

class GenerateWeeklyReport extends Command
{
    protected $signature   = 'reports:generate-weekly';
    protected $description = 'Génère et envoie le rapport hebdomadaire à chaque utilisateur';

    public function handle(): int
    {
        $this->info('Génération des rapports hebdomadaires...');

        User::withOnboardingDone()->chunk(50, function ($users) {
            foreach ($users as $user) {
                $user->notify(new DailyEvaluationNotification($user));
            }
        });

        $this->info('✅ Rapports envoyés.');

        return self::SUCCESS;
    }
}