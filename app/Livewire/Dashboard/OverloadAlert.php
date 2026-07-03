<?php
declare(strict_types=1);
namespace App\Livewire\Dashboard;
use App\Domain\Overload\Services\OverloadDetector;
use Livewire\Component;
class OverloadAlert extends Component
{
    public array $status    = [];
    public bool  $dismissed = false;
    public function mount(): void
    {
        $this->status = app(OverloadDetector::class)->detect(auth()->user(), today()->toDateString());
    }
    public function defer(): void
    {
        $count = app(OverloadDetector::class)->deferNonCritical(auth()->user(), today()->toDateString());
        $this->dismissed = true;
        $this->dispatch('toast', message: "📅 {$count} tâche(s) reportée(s) à demain !", type: 'success');
    }
    public function dismiss(): void { $this->dismissed = true; }
    public function render() { return view('livewire.dashboard.overload-alert'); }
}