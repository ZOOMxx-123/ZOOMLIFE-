<div class="space-y-3">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <span class="text-sm text-zinc-500">{{ $tasks->count() }} tache(s)</span>
            @php
                $done  = $tasks->where('status','completed')->count();
                $total = $tasks->count();
            @endphp
            @if($total > 0)
                <span class="text-xs text-zinc-600 ml-2">{{ $done }}/{{ $total }} completees</span>
            @endif
        </div>
        <button wire:click="openDrawer()" class="btn btn-primary">
            + Ajouter une tache
        </button>
    </div>

    {{-- Liste --}}
    @if($tasks->isEmpty())
        <div class="card text-center py-16">
            <p class="text-5xl mb-4">📭</p>
            <p class="text-zinc-400 font-medium text-lg">Aucune tache pour ce jour</p>
            <p class="text-zinc-600 text-sm mt-1">Clique sur "+ Ajouter" pour commencer</p>
            <button wire:click="openDrawer()" class="btn btn-primary mt-4">+ Ajouter une tache</button>
        </div>
    @else
        <div class="space-y-2">
            @foreach($tasks as $task)
                <div class="card group {{ $task->status === 'completed' ? 'opacity-70' : '' }}">
                    <div class="flex items-start gap-3">

                        {{-- Bouton completion --}}
                        <button wire:click="completeTask({{ $task->id }})"
                                title="{{ $task->status === 'completed' ? 'Completee' : 'Marquer comme completee' }}"
                                class="flex-shrink-0 mt-0.5 w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all
                                       {{ $task->status === 'completed'
                                           ? 'bg-emerald-500 border-emerald-500 text-white'
                                           : 'border-zinc-600 hover:border-emerald-400 hover:bg-emerald-500/10' }}">
                            @if($task->status === 'completed')
                                <span class="text-xs">✓</span>
                            @endif
                        </button>

                        {{-- Contenu --}}
                        <div class="flex-1 min-w-0">
                            {{-- Badges --}}
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="badge-{{ $task->priority }}">{{ strtoupper($task->priority) }}</span>

                                @if($task->start_time)
                                    <span class="text-xs font-mono text-zinc-500">
                                        {{ \Carbon\Carbon::parse($task->start_time)->format('H:i') }}
                                        @if($task->end_time)
                                            → {{ \Carbon\Carbon::parse($task->end_time)->format('H:i') }}
                                        @endif
                                    </span>
                                @endif

                                @if($task->category)
                                    <span class="text-xs px-2 py-0.5 rounded-full"
                                          style="background: {{ $task->category->color ?? '#6366f1' }}22; color: {{ $task->category->color ?? '#6366f1' }}; border: 1px solid {{ $task->category->color ?? '#6366f1' }}44">
                                        {{ $task->category->name }}
                                    </span>
                                @endif

                                @if($task->status === 'skipped')
                                    <span class="text-xs text-zinc-600 bg-zinc-800 px-2 py-0.5 rounded-full">Ignoree</span>
                                @endif
                            </div>

                            {{-- Titre --}}
                            <p class="font-medium text-zinc-100 {{ $task->status === 'completed' ? 'line-through text-zinc-500' : '' }}">
                                {{ $task->title }}
                            </p>

                            @if($task->description)
                                <p class="text-xs text-zinc-600 mt-0.5 truncate">{{ $task->description }}</p>
                            @endif

                            @if($task->estimated_duration)
                                <p class="text-xs text-zinc-700 mt-1">
                                    {{ $task->estimated_duration }} min estimees
                                    @if($task->status === 'completed' && $task->xp_earned > 0)
                                        · <span class="text-amber-400">+{{ $task->xp_earned }} XP</span>
                                    @endif
                                </p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button wire:click="openDrawer({{ $task->id }})"
                                    title="Modifier"
                                    class="btn btn-ghost btn-sm">
                                Editer
                            </button>
                            <button wire:click="skipTask({{ $task->id }})"
                                    title="Ignorer"
                                    class="btn btn-ghost btn-sm text-zinc-600">
                                Ignorer
                            </button>
                            <button wire:click="deleteTask({{ $task->id }})"
                                    wire:confirm="Supprimer cette tache ?"
                                    title="Supprimer"
                                    class="btn btn-danger btn-sm">
                                Suppr.
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Drawer --}}
    @if($showDrawer)
        <div class="fixed inset-0 z-40 flex justify-end">
            {{-- Overlay --}}
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"
                 wire:click="closeDrawer()"></div>

            {{-- Panel --}}
            <div class="relative w-full max-w-lg bg-zinc-900 border-l border-zinc-800 h-full overflow-y-auto shadow-2xl"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0">

                <div class="sticky top-0 bg-zinc-900 border-b border-zinc-800 px-6 py-4 flex items-center justify-between z-10">
                    <h3 class="font-bold text-lg text-zinc-100">
                        {{ $editTaskId ? 'Modifier la tache' : 'Nouvelle tache' }}
                    </h3>
                    <button wire:click="closeDrawer()" class="btn btn-ghost btn-sm text-zinc-400 hover:text-zinc-100">
                        Fermer
                    </button>
                </div>

                <div class="p-6">
                    @livewire('planning.task-drawer', ['date' => $date, 'taskId' => $editTaskId], key('drawer-'.$date.'-'.$editTaskId))
                </div>
            </div>
        </div>
    @endif
</div>