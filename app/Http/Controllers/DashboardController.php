<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Analytics\Services\InsightEngine;
use App\Domain\Gamification\Services\LevelService;
use App\Domain\Overload\Services\OverloadDetector;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly InsightEngine    $insightEngine,
        private readonly LevelService     $levelService,
        private readonly OverloadDetector $overloadDetector,
    ) {}

    public function index(Request $request): View
    {
        $user    = $request->user();
        $today   = now()->toDateString();

        $todayTasks = $user->tasks()
            ->with('category')
            ->where('scheduled_date', $today)
            ->ordered()
            ->get();

        $todayHabits = $user->habits()
            ->active()
            ->with(['logs' => fn ($q) => $q->where('logged_date', $today)])
            ->get();

        $dailyLog  = $user->dailyLogs()->where('date', $today)->first();
        $overload  = $this->overloadDetector->detect($user, $today);
        $insights  = $this->insightEngine->generate($user);
        $xpProgress = $this->levelService->getProgressToNextLevel($user);

        $topStreaks = $user->habits()
            ->active()
            ->where('streak_current', '>', 0)
            ->orderByDesc('streak_current')
            ->limit(3)
            ->get();

        $scoreHistory = $user->dailyLogs()
            ->recent(30)
            ->orderBy('date')
            ->get(['date', 'calculated_score', 'manual_score']);

        return view('dashboard', compact(
            'user', 'todayTasks', 'todayHabits', 'dailyLog',
            'overload', 'insights', 'xpProgress', 'topStreaks', 'scoreHistory'
        ));
    }
}