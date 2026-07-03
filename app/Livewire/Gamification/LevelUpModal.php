<?php
declare(strict_types=1);
namespace App\Livewire\Gamification;
use Livewire\Component;
class LevelUpModal extends Component
{
    public bool $show  = false;
    public int  $level = 1;
    protected function getListeners(): array { return ['level-up' => 'showModal']; }
    public function showModal(int $level): void
    {
        $this->level = $level;
        $this->show  = true;
    }
    public function close(): void { $this->show = false; }
    public function render() { return view('livewire.gamification.level-up-modal'); }
}   