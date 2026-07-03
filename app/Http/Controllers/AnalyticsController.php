<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Analytics\Services\InsightEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function __construct(
        private readonly InsightEngine $insightEngine,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
    
        $kpis = [
            'avg_score_7'  => round((float) ($user->dailyLogs()->recent(7)->avg('calculated_score') ?? 0), 1),
            'avg_score_30' => round((float) ($user->dailyLogs()->recent(30)->avg('calculated_score') ?? 0), 1),
            'avg_score_90' => round((float) ($user->dailyLogs()->recent(90)->avg('calculated_score') ?? 0), 1),
            'best_day'     => $user->dailyLogs()->orderByDesc('calculated_score')->first(),
            'total_xp'     => $user->xp,
            'total_tasks'  => $user->tasks()->where('status', 'completed')->count(),
            'total_badges' => $user->badges()->count(),
            'best_streak'  => (int) ($user->habits()->max('streak_max') ?? 0),
        ];
    
        $insights = $this->insightEngine->generate($user);
    
        return view('analytics.index', compact('kpis', 'insights'));
    }

    public function chartData(Request $request): JsonResponse
    {
        $user   = $request->user();
        $period = (int) $request->get('days', 30);

        // Courbe scores
        $scores = $user->dailyLogs()
            ->recent($period)
            ->orderBy('date')
            ->get(['date', 'calculated_score', 'manual_score'])
            ->map(fn ($log) => [
                'date'  => $log->date->format('d/m'),
                'score' => $log->final_score,
            ]);

        // Répartition par catégorie
        $byCategory = DB::table('tasks')
            ->join('categories', 'categories.id', '=', 'tasks.category_id')
            ->where('tasks.user_id', $user->id)
            ->where('tasks.status', 'completed')
            ->where('tasks.scheduled_date', '>=', now()->subDays($period)->toDateString())
            ->selectRaw('categories.name, categories.color, COUNT(*) as count')
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->orderByDesc('count')
            ->get();

        // Tâches planifiées vs complétées par semaine
        $weekly = DB::table('tasks')
            ->where('user_id', $user->id)
            ->where('scheduled_date', '>=', now()->subWeeks(8)->toDateString())
            ->selectRaw('YEARWEEK(scheduled_date, 1) as week, COUNT(*) as total, SUM(status = "completed") as completed')
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        return response()->json([
            'scores'      => $scores,
            'by_category' => $byCategory,
            'weekly'      => $weekly,
        ]);
    }

    public function weekly(Request $request): View
    {
        $user = $request->user();

        $weeklyStats = $user->dailyLogs()
            ->recent(7)
            ->orderBy('date')
            ->get();

        return view('analytics.weekly', compact('weeklyStats'));
    }

    public function monthly(Request $request): View
    {
        $user = $request->user();

        $monthlyStats = $user->dailyLogs()
            ->recent(30)
            ->orderBy('date')
            ->get();

        return view('analytics.monthly', compact('monthlyStats'));
    }
}