<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Habits\Services\HabitService;
use App\Http\Requests\Habits\StoreHabitRequest;
use App\Http\Requests\Habits\UpdateHabitRequest;
use App\Models\Habit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HabitController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly HabitService $habitService,
    ) {}

    public function index(Request $request): View
    {
        $user      = $request->user();
        $weekGrid  = $this->habitService->getWeekGrid($user);

        $habits = $user->habits()
            ->active()
            ->orderByDesc('streak_current')
            ->get();

        return view('habits.index', compact('habits', 'weekGrid'));
    }

    public function create(): View
    {
        return view('habits.create');
    }

    public function store(StoreHabitRequest $request): RedirectResponse
    {
        $request->user()->habits()->create($request->validated());

        return redirect()
            ->route('habits.index')
            ->with('success', '✅ Habitude créée !');
    }

    public function edit(Request $request, Habit $habit): View
    {
        $this->authorize('update', $habit);

        return view('habits.edit', compact('habit'));
    }

    public function update(UpdateHabitRequest $request, Habit $habit): RedirectResponse
    {
        $this->authorize('update', $habit);

        $habit->update($request->validated());

        return redirect()
            ->route('habits.index')
            ->with('success', '✅ Habitude mise à jour !');
    }

    public function destroy(Request $request, Habit $habit): RedirectResponse
    {
        $this->authorize('delete', $habit);

        $habit->update(['is_active' => false]);

        return redirect()
            ->route('habits.index')
            ->with('success', '📦 Habitude désactivée.');
    }
}