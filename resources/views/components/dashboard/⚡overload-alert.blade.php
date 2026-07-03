{{-- overload-alert.blade.php --}}
<div>
    @if($status['is_overloaded'] && !$dismissed)
        <div class="bg-amber-500/10 border border-amber-500/20 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚠️</span>
                <div class="flex-1">
                    <p class="font-medium text-amber-400">Risque de surcharge détecté</p>
                    <p class="text-sm text-zinc-400 mt-1">
                        Tu as planifié <strong class="text-amber-300">{{ $status['total_formatted'] }}</strong>
                        de tâches. Capacité recommandée avec ton énergie {{ $status['energy_level'] }} :
                        <strong class="text-zinc-300">{{ $status['limit_formatted'] }}</strong>
                    </p>
                    <div class="flex gap-2 mt-3">
                        <button wire:click="defer" class="btn btn-sm bg-amber-500/20 text-amber-400 hover:bg-amber-500/30">
                            📅 Reporter les non-critiques
                        </button>
                        <button wire:click="dismiss" class="btn btn-ghost btn-sm">Ignorer</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>