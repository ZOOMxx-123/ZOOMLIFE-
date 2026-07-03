<?php
declare(strict_types=1);
namespace App\Livewire\Dashboard;
use Livewire\Component;
class StreakHighlights extends Component
{
    public function render()
    {
        $streaks = auth()->user()->habits()->active()
            ->where('streak_current', '>', 0)
            ->orderByDesc('streak_current')
            ->limit(3)->get();
        return view('livewire.dashboard.streak-highlights', compact('streaks'));
    }
}