<?php

declare(strict_types=1);

namespace App\Livewire\Gamification;

use App\Domain\Gamification\Services\LevelService;
use Livewire\Component;

class XpBar extends Component
{
    public array $progress = [];

    protected LevelService $levelService;

    public function boot(LevelService $levelService): void
    {
        $this->levelService = $levelService;
    }

    public function mount(): void
    {
        $this->loadProgress();
    }

    public function loadProgress(): void
    {
        $this->progress = $this->levelService->getProgressToNextLevel(auth()->user());
    }

    protected function getListeners(): array
    {
        return ['xp-updated' => 'loadProgress'];
    }

    public function render()
    {
        return view('livewire.gamification.xp-bar');
    }
}