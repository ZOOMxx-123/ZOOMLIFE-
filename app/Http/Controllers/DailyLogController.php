<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DailyLogs\StoreDailyLogRequest;
use App\Models\DailyLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DailyLogController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request): View
    {
        $logs = $request->user()
            ->dailyLogs()
            ->orderByDesc('date')
            ->paginate(30);

        return view('logs.index', compact('logs'));
    }

    public function show(Request $request, string $date): View
    {
        $log = $request->user()
            ->dailyLogs()
            ->where('date', $date)
            ->firstOrFail();

        $tasks = $request->user()
            ->tasks()
            ->with('category')
            ->where('scheduled_date', $date)
            ->ordered()
            ->get();

        return view('logs.show', compact('log', 'tasks'));
    }

    public function store(StoreDailyLogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        DailyLog::updateOrCreate(
            ['user_id' => $request->user()->id, 'date' => $data['date']],
            $data
        );

        return redirect()
            ->route('journal.index')
            ->with('success', '📝 Bilan enregistré !');
    }

    public function update(StoreDailyLogRequest $request, string $date): RedirectResponse
    {
        $log = $request->user()
            ->dailyLogs()
            ->where('date', $date)
            ->firstOrFail();

        $log->update($request->validated());

        return back()->with('success', '✅ Bilan mis à jour !');
    }

    public function exportCsv(Request $request): StreamedResponse
{
    $logs = $request->user()
        ->dailyLogs()
        ->orderByDesc('date')
        ->get();

    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="zoomlife-journal-' . now()->format('Y-m-d') . '.csv"',
    ];

    $callback = function () use ($logs) {
        $file = fopen('php://output', 'w');
        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($file, ['Date','Score Final','Score Calcule','Humeur','Energie','Taches Total','Taches Completees','XP Gagne','Positif','Amelioration','Ressenti'], ';');
        foreach ($logs as $log) {
            fputcsv($file, [
                $log->date->format('d/m/Y'),
                $log->final_score,
                $log->calculated_score,
                $log->mood ?? '-',
                $log->energy_morning,
                $log->tasks_total,
                $log->tasks_completed,
                $log->xp_gained_today,
                $log->journal_positive ?? '',
                $log->journal_improvement ?? '',
                $log->journal_feeling ?? '',
            ], ';');
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}}