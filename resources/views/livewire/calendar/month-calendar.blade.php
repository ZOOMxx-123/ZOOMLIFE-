<div class="space-y-4">

    {{-- Calendrier --}}
    <div class="card">

        {{-- Navigation --}}
        <div class="flex items-center justify-between mb-4">
            <button wire:click="previousMonth"
                    class="btn btn-secondary btn-sm">
                Precedent
            </button>

            <div class="text-center">
                <h3 class="font-bold text-zinc-100 capitalize text-lg">
                    {{ $start->translatedFormat('F Y') }}
                </h3>
                @if(!$isCurrentMonth)
                    <button wire:click="goToCurrentMonth"
                            class="text-xs text-indigo-400 hover:text-indigo-300 mt-0.5">
                        Revenir au mois actuel
                    </button>
                @endif
            </div>

            <button wire:click="nextMonth"
                    class="btn btn-secondary btn-sm">
                Suivant
            </button>
        </div>

        {{-- Legende --}}
        <div class="flex items-center gap-3 mb-4 text-xs text-zinc-500 flex-wrap">
            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>18+</span>
            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>14+</span>
            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>10+</span>
            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span>-10</span>
            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-zinc-700 inline-block"></span>Aucun score</span>
        </div>

        {{-- En-tetes jours --}}
        <div class="grid grid-cols-7 mb-1">
            @foreach(['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] as $dayLabel)
                <div class="text-center text-xs font-medium text-zinc-500 py-1">{{ $dayLabel }}</div>
            @endforeach
        </div>

        {{-- Grille --}}
        <div class="space-y-1">
            @foreach($weeks as $week)
                <div class="grid grid-cols-7 gap-1">
                    @foreach($week as $cell)
                        <button
                            wire:click="selectDate('{{ $cell['date'] }}')"
                            @if(!$cell['isCurrentMonth']) disabled @endif
                            class="aspect-square flex flex-col items-center justify-center rounded-lg transition-all duration-150 relative
                                   {{ !$cell['isCurrentMonth'] ? 'opacity-15 cursor-default' : 'cursor-pointer' }}
                                   {{ $cell['isToday'] ? 'ring-2 ring-indigo-500' : '' }}
                                   {{ $selectedDate === $cell['date'] ? 'ring-2 ring-white ring-offset-1 ring-offset-zinc-950' : '' }}
                                   {{ $cell['hasLog']
                                       ? ($cell['score'] >= 18 ? 'bg-amber-400/20 hover:bg-amber-400/35'
                                       : ($cell['score'] >= 14 ? 'bg-emerald-500/20 hover:bg-emerald-500/35'
                                       : ($cell['score'] >= 10 ? 'bg-amber-500/20 hover:bg-amber-500/35'
                                       :                          'bg-rose-500/20 hover:bg-rose-500/35')))
                                       : ($cell['isCurrentMonth'] ? 'hover:bg-zinc-800' : '') }}">

                            <span class="text-xs font-medium leading-none
                                         {{ $cell['isToday']
                                             ? 'text-indigo-300 font-bold'
                                             : ($cell['isCurrentMonth'] ? 'text-zinc-200' : 'text-zinc-700') }}">
                                {{ $cell['day'] }}
                            </span>

                            @if($cell['hasLog'])
                                <span class="text-xs font-mono font-bold leading-none mt-0.5
                                             {{ $cell['score'] >= 18 ? 'text-amber-400'
                                             : ($cell['score'] >= 14 ? 'text-emerald-400'
                                             : ($cell['score'] >= 10 ? 'text-amber-500'
                                             : 'text-rose-400')) }}">
                                    {{ number_format($cell['score'], 0) }}
                                </span>
                            @elseif($cell['tasks_total'] > 0 && $cell['isCurrentMonth'])
                                <span class="text-zinc-600 text-xs leading-none mt-0.5">
                                    {{ $cell['tasks_total'] }}t
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    {{-- Detail du jour selectionne --}}
    @if($selectedDate)
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-zinc-100 capitalize">
                        {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l d F Y') }}
                    </h3>
                    @if($selectedTasks && $selectedTasks->isNotEmpty())
                        <p class="text-xs text-zinc-500 mt-0.5">
                            {{ $selectedTasks->where('status','completed')->count() }}/{{ $selectedTasks->count() }} taches completees
                        </p>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('planning.index', ['date' => $selectedDate]) }}"
                       class="btn btn-primary btn-sm">
                        Ouvrir le planning
                    </a>
                    <button wire:click="$set('selectedDate', null)"
                            class="btn btn-ghost btn-sm">
                        Fermer
                    </button>
                </div>
            </div>

            @if($selectedTasks && $selectedTasks->isNotEmpty())
                <div class="space-y-2">
                    @foreach($selectedTasks as $task)
                        <div class="flex items-center gap-3 p-3 rounded-lg
                                    {{ $task->status === 'completed' ? 'bg-emerald-500/5 border border-emerald-500/10' : 'bg-zinc-800/50' }}">

                            <span class="flex-shrink-0 w-5 h-5 rounded-full flex items-center justify-center text-xs
                                         {{ $task->status === 'completed' ? 'bg-emerald-500 text-white' : 'border border-zinc-600 text-zinc-600' }}">
                                {{ $task->status === 'completed' ? '✓' : '○' }}
                            </span>

                            <span class="badge-{{ $task->priority }} flex-shrink-0">{{ $task->priority }}</span>

                            <span class="text-sm flex-1 truncate
                                         {{ $task->status === 'completed' ? 'line-through text-zinc-500' : 'text-zinc-200' }}">
                                {{ $task->title }}
                            </span>

                            @if($task->start_time)
                                <span class="text-xs font-mono text-zinc-600 flex-shrink-0">
                                    {{ \Carbon\Carbon::parse($task->start_time)->format('H:i') }}
                                </span>
                            @endif

                            @if($task->xp_earned > 0)
                                <span class="text-xs text-amber-400 font-mono flex-shrink-0">
                                    +{{ $task->xp_earned }} XP
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-zinc-500 text-sm">Aucune tache planifiee ce jour</p>
                    <a href="{{ route('planning.index', ['date' => $selectedDate]) }}"
                       class="btn btn-primary btn-sm mt-3 inline-flex">
                        + Ajouter des taches
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>