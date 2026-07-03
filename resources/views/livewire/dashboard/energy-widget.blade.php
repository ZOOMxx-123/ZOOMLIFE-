<div>
    @if($compact)
        <div class="flex items-center gap-1">
            <button wire:click="setLevel('low')"
                    class="text-sm px-2 py-1 rounded-lg transition-all {{ $level === 'low' ? 'bg-rose-500/20 text-rose-400' : 'text-zinc-500 hover:text-zinc-300' }}">
                Faible
            </button>
            <button wire:click="setLevel('medium')"
                    class="text-sm px-2 py-1 rounded-lg transition-all {{ $level === 'medium' ? 'bg-amber-500/20 text-amber-400' : 'text-zinc-500 hover:text-zinc-300' }}">
                Moyenne
            </button>
            <button wire:click="setLevel('high')"
                    class="text-sm px-2 py-1 rounded-lg transition-all {{ $level === 'high' ? 'bg-emerald-500/20 text-emerald-400' : 'text-zinc-500 hover:text-zinc-300' }}">
                Elevee
            </button>
        </div>
    @else
        <div class="card">
            <h3 class="text-sm font-medium text-zinc-300 mb-3">Energie du matin</h3>
            <div class="grid grid-cols-3 gap-2">
                <button wire:click="setLevel('low')"
                        class="flex flex-col items-center gap-1.5 py-3 rounded-xl border-2 transition-all duration-200
                               {{ $level === 'low' ? 'border-rose-500 bg-rose-500/10 text-rose-400' : 'border-zinc-800 hover:border-zinc-600 text-zinc-500' }}">
                    <span class="text-2xl">🔴</span>
                    <span class="text-xs font-medium">Faible</span>
                </button>
                <button wire:click="setLevel('medium')"
                        class="flex flex-col items-center gap-1.5 py-3 rounded-xl border-2 transition-all duration-200
                               {{ $level === 'medium' ? 'border-amber-500 bg-amber-500/10 text-amber-400' : 'border-zinc-800 hover:border-zinc-600 text-zinc-500' }}">
                    <span class="text-2xl">🟡</span>
                    <span class="text-xs font-medium">Moyenne</span>
                </button>
                <button wire:click="setLevel('high')"
                        class="flex flex-col items-center gap-1.5 py-3 rounded-xl border-2 transition-all duration-200
                               {{ $level === 'high' ? 'border-emerald-500 bg-emerald-500/10 text-emerald-400' : 'border-zinc-800 hover:border-zinc-600 text-zinc-500' }}">
                    <span class="text-2xl">🟢</span>
                    <span class="text-xs font-medium">Elevee</span>
                </button>
            </div>
        </div>
    @endif
</div>