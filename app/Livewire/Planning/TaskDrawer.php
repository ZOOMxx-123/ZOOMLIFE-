<?php
declare(strict_types=1);
namespace App\Livewire\Planning;
use App\Domain\Tasks\Services\TaskService;
use App\Models\Task;
use Livewire\Component;
class TaskDrawer extends Component
{
    public string  $date;
    public ?int    $taskId             = null;
    public string  $title              = '';
    public ?int    $category_id        = null;
    public string  $priority           = 'medium';
    public string  $type               = 'obligation';
    public ?string $start_time         = null;
    public ?string $end_time           = null;
    public ?int    $estimated_duration = null;
    public ?string $description        = null;

    public function mount(string $date, ?int $taskId = null): void
    {
        $this->date   = $date;
        $this->taskId = $taskId;
        if ($taskId) {
            $task = Task::findOrFail($taskId);
            $this->fill([
                'title'              => $task->title,
                'category_id'        => $task->category_id,
                'priority'           => $task->priority,
                'type'               => $task->type,
                'start_time'         => $task->start_time ? substr($task->start_time, 0, 5) : null,
                'end_time'           => $task->end_time   ? substr($task->end_time, 0, 5)   : null,
                'estimated_duration' => $task->estimated_duration,
                'description'        => $task->description,
            ]);
        }
    }
    public function save(): void
    {
        $this->validate([
            'title'              => ['required', 'string', 'max:255'],
            'priority'           => ['required', 'in:critical,high,medium,low'],
            'type'               => ['required', 'in:obligation,meeting,priority,wellness,routine'],
            'category_id'        => ['nullable', 'exists:categories,id'],
            'start_time'         => ['nullable', 'date_format:H:i'],
            'end_time'           => ['nullable', 'date_format:H:i'],
            'estimated_duration' => ['nullable', 'integer', 'min:1'],
        ]);
        $data = [
            'title'              => $this->title,
            'category_id'        => $this->category_id,
            'priority'           => $this->priority,
            'type'               => $this->type,
            'start_time'         => $this->start_time,
            'end_time'           => $this->end_time,
            'estimated_duration' => $this->estimated_duration,
            'description'        => $this->description,
            'scheduled_date'     => $this->date,
        ];
        if ($this->taskId) {
            Task::findOrFail($this->taskId)->update($data);
        } else {
            app(TaskService::class)->create(auth()->user(), $data);
        }
        $this->dispatch('closeDrawer');
        $this->dispatch('toast', message: $this->taskId ? '✅ Tâche modifiée !' : '✅ Tâche créée !', type: 'success');
    }
    public function render()
    {
        $categories = auth()->user()->categories()->orderBy('name')->get();
        return view('livewire.planning.task-drawer', compact('categories'));
    }
}