<?php
declare(strict_types=1);
namespace App\Livewire\Dashboard;
use App\Domain\Analytics\Services\InsightEngine;
use Livewire\Component;
class InsightsPanel extends Component
{
    public array $insights = [];
    public function mount(): void
    {
        $this->insights = app(InsightEngine::class)->generate(auth()->user());
    }
    public function render() { return view('livewire.dashboard.insights-panel'); }
}