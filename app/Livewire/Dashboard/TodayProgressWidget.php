<?php
declare(strict_types=1);
namespace App\Livewire\Dashboard;
use App\Models\Task;
use Livewire\Component;
class TodayProgressWidget extends Component
{
    public int $total = 0;
    public int $done  = 0;
    public function mount(): void
    {
        $tasks       = Task::where('user_id', auth()->id())->where('scheduled_date', today())->get();
        $this->total = $tasks->count();
        $this->done  = $tasks->where('status', 'completed')->count();
    }
    protected function getListeners(): array { return ['task-completed' => 'mount']; }
    public function render() { return view('livewire.dashboard.today-progress-widget'); }
}