{{-- today-progress-widget.blade.php --}}
<div class="card text-center">
    <h3 class="text-sm font-medium text-zinc-400 mb-4">✅ Tâches du jour</h3>
    @php $pct = $total > 0 ? round(($done/$total)*100) : 0; @endphp
    <div class="relative inline-flex items-center justify-center w-24 h-24 mb-3">
        <svg class="w-full h-full -rotate-90" viewBox="0 0 96 96">
            <circle cx="48" cy="48" r="40" fill="none" stroke="#27272a" stroke-width="8"/>
            <circle cx="48" cy="48" r="40" fill="none" stroke="#10b981" stroke-width="8"
                    stroke-linecap="round"
                    stroke-dasharray="{{ 2 * M_PI * 40 }}"
                    stroke-dashoffset="{{ 2 * M_PI * 40 * (1 - $pct/100) }}"
                    class="transition-all duration-700"/>
        </svg>
        <span class="absolute font-mono font-bold text-lg text-zinc-100">{{ $pct }}%</span>
    </div>
    <p class="text-xs text-zinc-500">{{ $done }} / {{ $total }} complétées</p>
</div>