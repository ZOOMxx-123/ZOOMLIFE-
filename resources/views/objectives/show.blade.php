@extends('layouts.app')
@section('title', $objective->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <a href="{{ route('objectives.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
        <div class="flex gap-2">
            <a href="{{ route('objectives.edit', $objective) }}" class="btn btn-secondary btn-sm">✏️ Modifier</a>
        </div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div>
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-500/10 text-indigo-400">{{ ucfirst($objective->timeframe) }}</span>
                <h2 class="font-bold text-xl text-zinc-100 mt-2">{{ $objective->title }}</h2>
                @if($objective->description)
                    <p class="text-zinc-500 text-sm mt-1">{{ $objective->description }}</p>
                @endif
            </div>
            <span class="font-mono font-bold text-2xl text-indigo-400">{{ $objective->progress_percentage }}%</span>
        </div>

        <div class="h-3 bg-zinc-800 rounded-full overflow-hidden mb-4">
            <div class="h-full rounded-full transition-all duration-700
                         {{ $objective->progress_percentage >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}"
                 style="width: {{ $objective->progress_percentage }}%"></div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-zinc-500">Début</p>
                <p class="text-zinc-200 font-medium">{{ $objective->start_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-zinc-500">Fin</p>
                <p class="text-zinc-200 font-medium">{{ $objective->end_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-zinc-500">Statut</p>
                <p class="text-zinc-200 font-medium">{{ ucfirst($objective->status) }}</p>
            </div>
            <div>
                <p class="text-zinc-500">Jours restants</p>
                <p class="text-zinc-200 font-medium {{ $objective->days_remaining <= 7 ? 'text-amber-400' : '' }}">
                    {{ $objective->days_remaining }} jours
                </p>
            </div>
        </div>
    </div>

    {{-- Sous-objectifs --}}
    @if($objective->children->isNotEmpty())
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-3">Sous-objectifs</h3>
            <div class="space-y-2">
                @foreach($objective->children as $child)
                    <a href="{{ route('objectives.show', $child) }}"
                       class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg hover:bg-zinc-800 transition-all">
                        <span class="text-sm text-zinc-200">{{ $child->title }}</span>
                        <span class="text-xs font-mono text-indigo-400">{{ $child->progress_percentage }}%</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection