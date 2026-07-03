<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Objectives\StoreObjectiveRequest;
use App\Http\Requests\Objectives\UpdateObjectiveRequest;
use App\Models\Objective;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObjectiveController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $user    = $request->user();
        $yearly  = $user->objectives()->active()->byTimeframe('yearly')->with('children')->get();
        $monthly = $user->objectives()->active()->byTimeframe('monthly')->with('children')->get();
        $weekly  = $user->objectives()->active()->byTimeframe('weekly')->get();

        return view('objectives.index', compact('yearly', 'monthly', 'weekly'));
    }

    public function create(): View
    {
        return view('objectives.create');
    }

    public function store(StoreObjectiveRequest $request): RedirectResponse
    {
        $request->user()->objectives()->create($request->validated());

        return redirect()->route('objectives.index')->with('success', 'Objectif cree !');
    }

    public function show(Request $request, Objective $objective): View
    {
        if ($objective->user_id !== $request->user()->id) {
            abort(403);
        }

        $objective->load(['children', 'parent']);

        return view('objectives.show', compact('objective'));
    }

    public function edit(Request $request, Objective $objective): View
    {
        if ($objective->user_id !== $request->user()->id) {
            abort(403);
        }

        $parents = $request->user()
            ->objectives()
            ->where('id', '!=', $objective->id)
            ->active()
            ->get();

        return view('objectives.edit', compact('objective', 'parents'));
    }

    public function update(UpdateObjectiveRequest $request, Objective $objective): RedirectResponse
    {
        if ($objective->user_id !== $request->user()->id) {
            abort(403);
        }

        $objective->update($request->validated());

        if ($objective->progress_percentage >= 100 && $objective->status === 'active') {
            $objective->update(['status' => 'achieved']);
        }

        return redirect()->route('objectives.index')->with('success', 'Objectif mis a jour !');
    }

    public function destroy(Request $request, Objective $objective): RedirectResponse
    {
        if ($objective->user_id !== $request->user()->id) {
            abort(403);
        }

        $objective->update(['status' => 'failed']);

        return redirect()->route('objectives.index')->with('success', 'Objectif archive.');
    }
}