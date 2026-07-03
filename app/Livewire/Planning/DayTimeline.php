<?php

declare(strict_types=1);

namespace App\Livewire\Planning;

use App\Domain\Tasks\Services\TaskService;
use App\Models\Task;
use Livewire\Component;

class DayTimeline extends Component
{
    public string $date;
    public bool   $showDrawer  = false;
    public ?int   $editTaskId  = null;

    protected function getListeners(): array
    {
        return [
            'closeDrawer'    => 'closeDrawer',
            'task-completed' => '$refresh',
        ];
    }

    public function mount(string $date): void
    {
        $this->date = $date;
    }

    public function completeTask(int $taskId): void
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($taskId);
        $completed = app(TaskService::class)->complete($task);
        $this->dispatch('toast', message: 'Tache completee ! +' . $completed->xp_earned . ' XP', type: 'success');
    }

    public function skipTask(int $taskId): void
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($taskId);
        $task->update(['status' => 'skipped']);
        $this->dispatch('toast', message: 'Tache ignoree', type: 'warning');
    }

    public function deleteTask(int $taskId): void
    {
        Task::where('user_id', auth()->id())->findOrFail($taskId)->delete();
        $this->dispatch('toast', message: 'Tache supprimee', type: 'success');
    }

    public function openDrawer(?int $taskId = null): void
    {
        $this->editTaskId = $taskId;
        $this->showDrawer = true;
    }

    public function closeDrawer(): void
    {
        $this->showDrawer = false;
        $this->editTaskId = null;
    }

    public function render()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->with('category')
            ->where('scheduled_date', $this->date)
            ->orderBy('position')
            ->orderBy('start_time')
            ->get();

        return view('livewire.planning.day-timeline', compact('tasks'));
    }
}