<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Tasks\Services\TaskService;
use App\Http\Requests\Tasks\StoreTaskRequest;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly TaskService $taskService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $tasks = $user->tasks()
            ->with('category')
            ->when($request->filled('date'),     fn ($q) => $q->where('scheduled_date', $request->date))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->priority))
            ->when($request->filled('status'),   fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('search'),   fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->orderBy('scheduled_date', 'desc')
            ->orderBy('position')
            ->paginate(20);

        $categories = $user->categories()->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function create(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        $date       = $request->get('date', now()->toDateString());

        return view('tasks.create', compact('categories', 'date'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = $this->taskService->create($request->user(), $request->validated());

        return redirect()
            ->route('planning.index', ['date' => $task->scheduled_date->toDateString()])
            ->with('success', '✅ Tâche créée avec succès !');
    }

    public function show(Request $request, Task $task): View
    {
        $this->authorize('view', $task);

        $task->load(['category', 'subtasks', 'parentTask']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Request $request, Task $task): View
    {
        $this->authorize('update', $task);

        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update($request->validated());

        return redirect()
            ->route('planning.index', ['date' => $task->scheduled_date->toDateString()])
            ->with('success', '✅ Tâche mise à jour !');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $date = $task->scheduled_date->toDateString();
        $task->delete();

        return redirect()
            ->route('planning.index', ['date' => $date])
            ->with('success', '🗑️ Tâche supprimée.');
    }

    public function complete(Request $request, Task $task): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $task);

        $task = $this->taskService->complete($task);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'xp_earned'  => $task->xp_earned,
                'message'    => "✅ Tâche complétée · +{$task->xp_earned} XP",
            ]);
        }

        return back()->with('success', "✅ Tâche complétée · +{$task->xp_earned} XP");
    }

    public function duplicate(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $targetDate = $request->get('date', now()->addDay()->toDateString());
        $this->taskService->duplicate($task, $targetDate);

        return back()->with('success', '📋 Tâche dupliquée !');
    }

    public function archive(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return back()->with('success', '📦 Tâche archivée.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'date'       => ['required', 'date'],
            'ordered_ids'=> ['required', 'array'],
            'ordered_ids.*' => ['integer'],
        ]);

        $this->taskService->reorderForDate(
            $request->user(),
            $request->date,
            $request->ordered_ids
        );

        return response()->json(['success' => true]);
    }
}