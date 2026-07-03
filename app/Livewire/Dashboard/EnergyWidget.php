<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard;

use App\Models\EnergyLog;
use Livewire\Component;

class EnergyWidget extends Component
{
    public bool   $compact = false;
    public string $level   = 'medium';

    public function mount(bool $compact = false): void
    {
        $this->compact = $compact;

        $log = EnergyLog::where('user_id', auth()->id())
            ->where('logged_date', today()->toDateString())
            ->first();

        $this->level = $log?->level ?? auth()->user()->energy_level ?? 'medium';
    }

    public function setLevel(string $level): void
    {
        if (!in_array($level, ['low', 'medium', 'high'])) return;

        $this->level = $level;

        EnergyLog::updateOrCreate(
            ['user_id' => auth()->id(), 'logged_date' => today()->toDateString()],
            ['level' => $level]
        );

        auth()->user()->update(['energy_level' => $level]);

        $this->dispatch('toast', message: 'Energie mise a jour : ' . ucfirst($level), type: 'success');
    }

    public function render()
    {
        return view('livewire.dashboard.energy-widget');
    }
}