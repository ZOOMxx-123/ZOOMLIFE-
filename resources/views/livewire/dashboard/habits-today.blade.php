<div class="space-y-2">
    @forelse(auth()->user()->habits()->active()->get() as $habit)
        @php
            $log = $habit->logForDate(now()->toDateString());
            $done = $log?->status === 'done';
        @endphp
        <div class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg">
            <div class="flex items-center gap-3">
                <span class="text-xl">{{ $habit->icon ?? '✅' }}</span>
                <div>
                    <p class="text-sm font-medium text-zinc-200 {{ $done ? 'line-through text-zinc-500' : '' }}">
                        {{ $habit->title }}
                    </p>
                    <p class="text-xs text-zinc-600">🔥 {{ $habit->streak_current }} jours</p>
                </div>
            </div>
            <span class="text-lg">{{ $done ? '✅' : '⭕' }}</span>
        </div>
    @empty
        <p class="text-xs text-zinc-600 text-center py-4">Aucune habitude active.</p>
    @endforelse
</div>