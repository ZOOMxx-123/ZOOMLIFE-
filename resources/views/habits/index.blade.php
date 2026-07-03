@extends('layouts.app')
@section('title', 'Habitudes')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-xl text-zinc-100">Habitudes</h2>
            <p class="text-sm text-zinc-500 mt-0.5">{{ $habits->count() }} habitude(s) active(s)</p>
        </div>
        <a href="{{ route('habits.create') }}" class="btn btn-primary">
            + Nouvelle habitude
        </a>
    </div>

    {{-- Grille semaine --}}
    @livewire('habits.habit-grid')

    {{-- Liste des habitudes --}}
    @if($habits->isEmpty())
        <div class="card text-center py-12">
            <p class="text-5xl mb-4">🌱</p>
            <p class="text-zinc-300 font-semibold text-lg">Aucune habitude active</p>
            <p class="text-zinc-500 text-sm mt-1">Cree ta premiere habitude pour commencer a tracker ta progression</p>
            <a href="{{ route('habits.create') }}" class="btn btn-primary mt-5 inline-flex">
                + Creer une habitude
            </a>
        </div>
    @else
        <div>
            <h3 class="text-sm font-semibold text-zinc-400 uppercase tracking-wider mb-3">
                Mes habitudes
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($habits as $habit)
                    @php
                        $log  = $habit->logForDate(today()->toDateString());
                        $done = $log?->status === 'done';
                    @endphp
                    <div class="card group">

                        {{-- Header carte --}}
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                                     style="background: {{ $habit->color ?? '#6366f1' }}22; border: 1px solid {{ $habit->color ?? '#6366f1' }}44">
                                    {{ $habit->icon ?? 'H' }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-zinc-100 truncate">{{ $habit->title }}</p>
                                    <p class="text-xs text-zinc-500 mt-0.5">
                                        {{ $habit->target_count }}x par jour
                                        @if($habit->unit) · {{ $habit->unit }} @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-1 flex-shrink-0">
                                <a href="{{ route('habits.edit', $habit) }}"
                                   class="btn btn-ghost btn-sm">
                                    Editer
                                </a>
                                <form method="POST" action="{{ route('habits.destroy', $habit) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Desactiver cette habitude ?')">
                                        X
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Streaks --}}
                        <div class="flex items-center gap-6 mb-3">
                            <div>
                                <p class="font-mono font-bold text-amber-400 text-xl leading-none">
                                    {{ $habit->streak_current }}
                                </p>
                                <p class="text-xs text-zinc-500 mt-0.5">jours en cours</p>
                            </div>
                            <div>
                                <p class="font-mono font-bold text-zinc-400 text-xl leading-none">
                                    {{ $habit->streak_max }}
                                </p>
                                <p class="text-xs text-zinc-600 mt-0.5">record</p>
                            </div>
                        </div>

                        {{-- Jours de la semaine --}}
                        <div class="flex gap-1 mb-3">
                            @php
                                $joursLabels = ['D','L','M','M','J','V','S'];
                            @endphp
                            @foreach($joursLabels as $i => $jour)
                                <span class="w-6 h-6 rounded-full text-xs flex items-center justify-center font-medium
                                             {{ in_array($i, (array)$habit->frequency) ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30' : 'bg-zinc-800 text-zinc-600' }}">
                                    {{ $jour }}
                                </span>
                            @endforeach
                        </div>

                        {{-- Bouton valider aujourd'hui --}}
                        <form method="POST" action="{{ route('habits.log', $habit) }}">
                            @csrf
                            <input type="hidden" name="date" value="{{ today()->toDateString() }}">
                            <input type="hidden" name="status" value="{{ $done ? 'missed' : 'done' }}">
                            <button type="submit"
                                    class="btn btn-sm w-full justify-center transition-all
                                           {{ $done
                                               ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/25'
                                               : 'btn-secondary hover:bg-zinc-700' }}">
                                {{ $done ? 'Valide aujourd\'hui ! Annuler ?' : 'Valider aujourd\'hui' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection