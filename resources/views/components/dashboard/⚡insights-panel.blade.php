<?php

use Livewire\Component;

new class extends Component
{
    //{{-- insights-panel.blade.php --}}
<div class="card">
    <h3 class="font-display font-semibold text-zinc-100 mb-3">💡 Insights</h3>
    <div class="space-y-3">
        @forelse($insights as $insight)
            <div class="flex items-start gap-3 p-3 bg-zinc-800/50 rounded-lg">
                <span class="text-lg">{{ match($insight['icon'] ?? '') {
                    'clock' => '⏰', 'arrow-trending-down' => '📉',
                    'trophy' => '🏆', 'fire' => '🔥', default => '💡'
                } }}</span>
                <p class="text-xs text-zinc-400 leading-relaxed">{{ $insight['message'] }}</p>
            </div>
        @empty
            <p class="text-xs text-zinc-600 text-center py-3">Pas encore assez de données.</p>
        @endforelse
    </div>
</div>
};
?>

<div>
    {{-- Very little is needed to make a happy life. - Marcus Aurelius --}}
</div>