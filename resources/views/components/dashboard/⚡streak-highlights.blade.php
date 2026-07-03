{{-- streak-highlights.blade.php --}}
<div class="card">
    <h3 class="text-sm font-medium text-zinc-400 mb-3">🔥 Top Streaks</h3>
    @forelse($streaks as $habit)
        <div class="flex items-center justify-between py-2 border-b border-zinc-800 last:border-0">
            <span class="text-sm text-zinc-300 truncate">{{ $habit->icon }} {{ $habit->title }}</span>
            <span class="font-mono font-bold text-amber-400 flex-shrink-0 ml-2">
                {{ $habit->streak_current }}j 🔥
            </span>
        </div>
    @empty
        <p class="text-xs text-zinc-600 text-center py-3">Aucun streak actif.</p>
    @endforelse
</div>