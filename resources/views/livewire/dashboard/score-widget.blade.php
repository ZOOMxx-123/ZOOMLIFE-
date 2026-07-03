<div class="card text-center">
    <h3 class="text-sm font-medium text-zinc-400 mb-4">📊 Score du jour</h3>
    @php
        $pct    = $score ? ($score / 20) * 100 : 0;
        $color  = $score >= 18 ? '#fbbf24' : ($score >= 14 ? '#10b981' : ($score >= 10 ? '#f59e0b' : '#f43f5e'));
        $radius = 52;
        $circ   = 2 * M_PI * $radius;
        $dash   = $circ - ($pct / 100 * $circ);
    @endphp
    <div class="relative inline-flex items-center justify-center w-28 h-28 mb-4">
        <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="{{ $radius }}" fill="none" stroke="#27272a" stroke-width="8"/>
            <circle cx="60" cy="60" r="{{ $radius }}" fill="none"
                    stroke="{{ $color }}" stroke-width="8" stroke-linecap="round"
                    stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $dash }}"
                    class="transition-all duration-700"/>
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="font-mono font-bold text-2xl text-zinc-100">{{ $score ? number_format($score, 1) : '—' }}</span>
            <span class="text-xs text-zinc-500">/ 20</span>
        </div>
    </div>
    @if($tasksTotal > 0)
        <p class="text-xs text-zinc-500">{{ $tasksDone }} / {{ $tasksTotal }} tâches</p>
    @endif
    <div class="mt-3">
        <a href="{{ route('journal.index') }}" class="btn btn-ghost btn-sm">✏️ Bilan</a>
    </div>
</div>