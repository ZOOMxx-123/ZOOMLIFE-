<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Habits\Services\HabitService;
use App\Models\Habit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HabitLogController extends Controller
{
    public function __construct(
        private readonly HabitService $habitService,
    ) {}

    public function store(Request $request, Habit $habit): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $habit);

        $request->validate([
            'date'   => ['required', 'date'],
            'status' => ['required', 'in:done,missed,partial'],
            'count'  => ['nullable', 'integer', 'min:0'],
            'note'   => ['nullable', 'string', 'max:500'],
        ]);

        $log = $this->habitService->logHabit(
            habit:  $habit,
            date:   $request->date,
            status: $request->status,
            count:  $request->count ?? $habit->target_count,
            note:   $request->note,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success'        => true,
                'status'         => $log->status,
                'streak_current' => $habit->fresh()->streak_current,
                'streak_max'     => $habit->fresh()->streak_max,
            ]);
        }

        return back()->with('success', '✅ Habitude enregistrée !');
    }

    public function update(Request $request, Habit $habit, string $date): JsonResponse
    {
        $this->authorize('update', $habit);

        $request->validate([
            'status' => ['required', 'in:done,missed,partial'],
            'count'  => ['nullable', 'integer', 'min:0'],
        ]);

        $log = $this->habitService->logHabit(
            habit:  $habit,
            date:   $date,
            status: $request->status,
            count:  $request->count ?? $habit->target_count,
        );

        return response()->json([
            'success'        => true,
            'status'         => $log->status,
            'streak_current' => $habit->fresh()->streak_current,
        ]);
    }
}