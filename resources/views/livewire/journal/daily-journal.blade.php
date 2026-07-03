<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Formulaire --}}
    <div class="lg:col-span-2 card space-y-5">

        {{-- Navigation date --}}
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-zinc-100 text-lg">
                    Bilan du {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                </h3>
                @if($saved)
                    <p class="text-xs text-emerald-400 mt-0.5">Enregistre avec succes !</p>
                @endif
            </div>

            <div class="flex items-center gap-1">
                <button wire:click="previousDay"
                        class="btn btn-secondary btn-sm">
                    Prec.
                </button>

                <input wire:model.live="date"
                       type="date"
                       class="input w-auto text-sm text-center"
                       max="{{ now()->toDateString() }}">

                @if(!$isToday)
                    <button wire:click="nextDay"
                            class="btn btn-secondary btn-sm">
                        Suiv.
                    </button>
                    <button wire:click="goToToday"
                            class="btn btn-ghost btn-sm text-indigo-400">
                        Auj.
                    </button>
                @else
                    <button disabled class="btn btn-ghost btn-sm text-zinc-700">Suiv.</button>
                @endif
            </div>
        </div>

        {{-- Ce qui s'est bien passe --}}
        <div>
            <label class="label">Ce qui s'est bien passe</label>
            <textarea wire:model="journal_positive"
                      rows="4"
                      class="input resize-none"
                      placeholder="Les reussites du jour, les moments positifs, ce dont tu es fier..."></textarea>
        </div>

        {{-- Amelioration --}}
        <div>
            <label class="label">Ce que j'ameliore demain</label>
            <textarea wire:model="journal_improvement"
                      rows="4"
                      class="input resize-none"
                      placeholder="Les points a ameliorer, les lecons apprises, les ajustements..."></textarea>
        </div>

        {{-- Ressenti --}}
        <div>
            <label class="label">Comment je me sens</label>
            <textarea wire:model="journal_feeling"
                      rows="3"
                      class="input resize-none"
                      placeholder="Mon etat d'esprit, mes emotions, mon niveau d'energie..."></textarea>
        </div>

        {{-- Humeur + Note --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="label">Humeur du jour</label>
                <select wire:model="mood" class="input">
                    <option value="">Choisir une humeur...</option>
                    <option value="excellent">Excellent</option>
                    <option value="good">Bien</option>
                    <option value="neutral">Neutre</option>
                    <option value="difficult">Difficile</option>
                    <option value="terrible">Terrible</option>
                </select>
            </div>
            <div>
                <label class="label">Note personnelle (/20)</label>
                <input wire:model="manual_score"
                       type="number"
                       min="0"
                       max="20"
                       step="0.5"
                       class="input font-mono"
                       placeholder="Ex: 16.5">
            </div>
        </div>

        {{-- Bouton --}}
        <button wire:click="save"
                wire:loading.attr="disabled"
                class="btn btn-primary w-full justify-center">
            <span wire:loading.remove>Enregistrer le bilan</span>
            <span wire:loading>Enregistrement...</span>
        </button>
    </div>

    {{-- Historique --}}
    <div class="space-y-2">
        <h3 class="text-sm font-semibold text-zinc-400 uppercase tracking-wider mb-3">
            Entrees recentes
        </h3>

        @forelse($recentLogs as $log)
            <button wire:click="$set('date', '{{ $log->date->toDateString() }}')"
                    class="w-full text-left p-3 rounded-xl border transition-all duration-200
                           {{ $date === $log->date->toDateString()
                               ? 'bg-indigo-500/10 border-indigo-500/40 ring-1 ring-indigo-500/20'
                               : 'bg-zinc-800/50 border-zinc-800 hover:border-zinc-700 hover:bg-zinc-800' }}">

                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-medium text-zinc-300 capitalize">
                        {{ $log->date->translatedFormat('D d M') }}
                    </span>
                    @if($log->final_score)
                        <span class="text-xs font-mono font-bold {{ $log->score_color }}">
                            {{ number_format($log->final_score, 1) }}/20
                        </span>
                    @endif
                </div>

                @if($log->journal_positive)
                    <p class="text-xs text-zinc-500 truncate leading-relaxed">
                        {{ Str::limit($log->journal_positive, 60) }}
                    </p>
                @elseif($log->mood)
                    <p class="text-xs text-zinc-600">
                        Humeur : {{ match($log->mood) {
                            'excellent' => 'Excellent',
                            'good'      => 'Bien',
                            'neutral'   => 'Neutre',
                            'difficult' => 'Difficile',
                            'terrible'  => 'Terrible',
                            default     => $log->mood
                        } }}
                    </p>
                @else
                    <p class="text-xs text-zinc-700">Score enregistre</p>
                @endif
            </button>
        @empty
            <div class="text-center py-8 px-4">
                <p class="text-zinc-600 text-sm">Aucune entree de journal</p>
                <p class="text-zinc-700 text-xs mt-1">Remplis ton premier bilan !</p>
            </div>
        @endforelse
    </div>
</div>