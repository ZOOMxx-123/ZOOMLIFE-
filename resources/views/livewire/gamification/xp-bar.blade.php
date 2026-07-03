<div class="space-y-1">
    <div class="flex items-center justify-between text-xs">
        <span class="text-amber-400 font-mono font-medium">Niv.{{ $progress['current_level'] }}</span>
        <span class="text-zinc-500">{{ number_format($progress['progress_xp']) }} / {{ number_format($progress['needed_xp']) }} XP</span>
    </div>
    <div class="h-1.5 bg-zinc-800 rounded-full overflow-hidden">
        <div class="h-full bg-gradient-to-r from-amber-500 to-amber-300 rounded-full transition-all duration-700"
             style="width: {{ $progress['percentage'] }}%"></div>
    </div>
</div>