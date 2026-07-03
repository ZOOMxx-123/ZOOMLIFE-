@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-4">

    <div class="flex items-center justify-between">
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
        <div class="flex gap-2">
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">✏️ Modifier</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-{{ $task->priority }}">{{ strtoupper($task->priority) }}</span>
                    <span class="text-xs px-2 py-0.5 rounded bg-zinc-800 text-zinc-400">{{ $task->type }}</span>
                    @if($task->category)
                        <span class="text-xs px-2 py-0.5 rounded bg-zinc-800 text-zinc-400">{{ $task->category->name }}</span>
                    @endif
                </div>
                <h2 class="font-bold text-xl text-zinc-100 {{ $task->status === 'completed' ? 'line-through text-zinc-400' : '' }}">
                    {{ $task->title }}
                </h2>
                @if($task->description)
                    <p class="text-zinc-500 text-sm mt-2">{{ $task->description }}</p>
                @endif
            </div>
            @if($task->status !== 'completed')
                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-primary flex-shrink-0">✅ Terminer</button>
                </form>
            @else
                <span class="text-emerald-400 font-medium text-sm flex-shrink-0">+{{ $task->xp_earned }} XP ✨</span>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm border-t border-zinc-800 pt-4">
            <div>
                <p class="text-zinc-500 text-xs">Date</p>
                <p class="text-zinc-200 font-medium">{{ $task->scheduled_date->format('d/m/Y') }}</p>
            </div>
            @if($task->start_time)
                <div>
                    <p class="text-zinc-500 text-xs">Horaire</p>
                    <p class="text-zinc-200 font-medium font-mono">
                        {{ \Carbon\Carbon::parse($task->start_time)->format('H:i') }}
                        @if($task->end_time) → {{ \Carbon\Carbon::parse($task->end_time)->format('H:i') }} @endif
                    </p>
                </div>
            @endif
            @if($task->estimated_duration)
                <div>
                    <p class="text-zinc-500 text-xs">Durée estimée</p>
                    <p class="text-zinc-200 font-medium">{{ $task->estimated_duration }} min</p>
                </div>
            @endif
            <div>
                <p class="text-zinc-500 text-xs">Statut</p>
                <p class="text-zinc-200 font-medium">{{ ucfirst($task->status) }}</p>
            </div>
        </div>
    </div>

    {{-- Sous-tâches --}}
    @if($task->subtasks->isNotEmpty())
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-3">Sous-tâches ({{ $task->subtask_progress }}%)</h3>
            <div class="h-1.5 bg-zinc-800 rounded-full mb-3">
                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $task->subtask_progress }}%"></div>
            </div>
            @foreach($task->subtasks as $sub)
                <div class="flex items-center gap-3 py-2 border-b border-zinc-800 last:border-0">
                    <span class="{{ $sub->status === 'completed' ? 'text-emerald-400' : 'text-zinc-600' }}">
                        {{ $sub->status === 'completed' ? '✅' : '○' }}
                    </span>
                    <span class="text-sm {{ $sub->status === 'completed' ? 'line-through text-zinc-500' : 'text-zinc-200' }}">{{ $sub->title }}</span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Actions rapides --}}
    <div class="flex gap-3">
        <form method="POST" action="{{ route('tasks.duplicate', $task) }}" class="flex-1">
            @csrf
            <input type="hidden" name="date" value="{{ now()->addDay()->toDateString() }}">
            <button type="submit" class="btn btn-secondary w-full justify-center">📋 Dupliquer pour demain</button>
        </form>
        <a href="{{ route('planning.index', ['date' => $task->scheduled_date->toDateString()]) }}"
           class="btn btn-ghost flex-1 justify-center">📅 Voir dans le planning</a>
    </div>
</div>
@endsection