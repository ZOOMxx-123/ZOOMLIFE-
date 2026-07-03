<?php
declare(strict_types=1);
namespace App\Domain\Analytics\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
final class InsightEngine
{
    public function generate(User $user): array
    {
        $insights = [];
        $peak = $this->detectPeakHour($user);
        if ($peak) $insights[] = $peak;
        $decline = $this->detectHabitDecline($user);
        if ($decline) $insights[] = $decline;
        $best = $this->detectBestCategory($user);
        if ($best) $insights[] = $best;
        $streak = $this->detectStreakAlert($user);
        if ($streak) $insights[] = $streak;
        return array_slice($insights, 0, 3);
    }

    private function detectPeakHour(User $user): ?array
    {
        $result = DB::table('tasks')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereNotNull('start_time')
            ->selectRaw('HOUR(start_time) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderByDesc('count')
            ->first();
        if (!$result) return null;
        $total = $user->tasks()->where('status', 'completed')->count();
        $pct   = $total > 0 ? round(($result->count / $total) * 100) : 0;
        return [
            'type'    => 'peak_hour',
            'icon'    => 'clock',
            'color'   => 'indigo',
            'message' => "Tu accomplis {$pct}% de tes tâches entre {$result->hour}h et " . ($result->hour + 2) . "h.",
        ];
    }

    private function detectHabitDecline(User $user): ?array
    {
        $thisWeek = DB::table('habit_logs')
            ->join('habits', 'habits.id', '=', 'habit_logs.habit_id')
            ->where('habits.user_id', $user->id)
            ->whereBetween('habit_logs.logged_date', [now()->subDays(7)->toDateString(), now()->toDateString()])
            ->where('habit_logs.status', 'done')->count();
        $lastWeek = DB::table('habit_logs')
            ->join('habits', 'habits.id', '=', 'habit_logs.habit_id')
            ->where('habits.user_id', $user->id)
            ->whereBetween('habit_logs.logged_date', [now()->subDays(14)->toDateString(), now()->subDays(8)->toDateString()])
            ->where('habit_logs.status', 'done')->count();
        if ($lastWeek === 0 || $thisWeek >= $lastWeek) return null;
        $delta = round((($lastWeek - $thisWeek) / $lastWeek) * 100);
        return [
            'type'    => 'habit_decline',
            'icon'    => 'arrow-trending-down',
            'color'   => 'amber',
            'message' => "Ton taux d'habitudes est en baisse de {$delta}% vs la semaine dernière.",
        ];
    }

    private function detectBestCategory(User $user): ?array
{
    $result = DB::table('tasks')
        ->join('categories', 'categories.id', '=', 'tasks.category_id')
        ->where('tasks.user_id', $user->id)
        ->whereNotNull('tasks.category_id')
        ->selectRaw('categories.name, COUNT(*) as total, SUM(tasks.status = "completed") as done_count')
        ->groupBy('categories.id', 'categories.name')
        ->havingRaw('COUNT(*) >= 5')
        ->orderByRaw('SUM(tasks.status = "completed") / COUNT(*) DESC')
        ->first();

    if (!$result) return null;

    $pct = $result->total > 0 ? round(($result->done_count / $result->total) * 100) : 0;

    return [
        'type'    => 'best_category',
        'icon'    => 'trophy',
        'color'   => 'emerald',
        'message' => "Ta catégorie la plus productive est '{$result->name}' ({$pct}% de réussite).",
    ];
}

    private function detectStreakAlert(User $user): ?array
    {
        $habit = $user->habits()->active()
            ->where('streak_current', '>', 3)
            ->orderByDesc('streak_current')
            ->first();
        if (!$habit) return null;
        $todayLog = $habit->logForDate(now()->toDateString());
        if ($todayLog) return null;
        return [
            'type'    => 'streak_alert',
            'icon'    => 'fire',
            'color'   => 'rose',
            'message' => "Ton streak '{$habit->title}' ({$habit->streak_current} jours) risque de s'interrompre ce soir !",
        ];
    }
}