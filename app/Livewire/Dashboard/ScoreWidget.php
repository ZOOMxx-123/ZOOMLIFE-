<?php
declare(strict_types=1);
namespace App\Livewire\Dashboard;
use App\Models\DailyLog;
use Livewire\Component;
class ScoreWidget extends Component
{
    public ?float  $score      = null;
    public int     $tasksTotal = 0;
    public int     $tasksDone  = 0;
    public ?string $mood       = null;
    public function mount(): void { $this->load(); }
    public function load(): void
    {
        $log = DailyLog::where('user_id', auth()->id())
            ->where('date', today()->toDateString())
            ->first();
        $this->score      = $log?->final_score;
        $this->tasksTotal = $log?->tasks_total ?? 0;
        $this->tasksDone  = $log?->tasks_completed ?? 0;
        $this->mood       = $log?->mood;
    }
    protected function getListeners(): array
    {
        return ['score-updated' => 'load', 'task-completed' => 'load'];
    }
    public function render() { return view('livewire.dashboard.score-widget'); }
}