<div>
    @if($show)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="bg-zinc-900 border border-zinc-700 rounded-2xl p-8 text-center max-w-sm w-full shadow-2xl">
                <div class="text-6xl mb-4">🎉</div>
                <h2 class="font-display text-2xl font-bold mb-2 text-indigo-400">Niveau supérieur !</h2>
                <p class="text-zinc-400 mb-2">Tu as atteint le</p>
                <div class="text-5xl font-mono font-bold text-amber-400 mb-4">Niv. {{ $level }}</div>
                <p class="text-sm text-zinc-500 mb-6">Continue comme ça ! 🚀</p>
                <button wire:click="close" class="btn btn-primary w-full justify-center">
                    Continuer l'aventure
                </button>
            </div>
        </div>
    @endif
</div>