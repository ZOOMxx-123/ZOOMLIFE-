<?php
declare(strict_types=1);
namespace App\Livewire\Notifications;
use Livewire\Component;
class ToastContainer extends Component
{
    public int $unreadCount = 0;
    public function mount(): void
    {
        $this->unreadCount = auth()->user()->notifications()->whereNull('read_at')->count();
    }
    protected function getListeners(): array { return ['toast' => 'showToast']; }
    public function showToast(string $message, string $type = 'success'): void
    {
        $this->dispatch('show-toast', message: $message, type: $type);
    }
    public function markAllRead(): void
    {
        auth()->user()->notifications()->update(['read_at' => now()]);
        $this->unreadCount = 0;
    }
    public function render()
    {
        $notifications = auth()->user()->notifications()->latest()->limit(8)->get();
        return view('livewire.notifications.toast-container', compact('notifications'));
    }
}