@extends('layouts.app')
@section('title', 'Tâches')

@section('content')
<div class="space-y-4">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-zinc-100">✅ Mes Tâches</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Nouvelle tâche</a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="card flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[150px]">
            <label class="label">Recherche</label>
            <input name="search" type="text" class="input" placeholder="Titre..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="label">Date</label>
            <input name="date" type="date" class="input" value="{{ request('date') }}">
        </div>
        <div>
            <label class="label">Priorité</label>
            <select name="priority" class="input">
                <option value="">Toutes</option>
                @foreach(['critical','high','medium','low'] as $p)
                    <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Statut</label>
            <select name="status" class="input">
                <option value="">Tous</option>
                @foreach(['pending','in_progress','completed','skipped'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Catégorie</label>
            <select name="category" class="input">
                <option value="">Toutes</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Filtrer</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Reset</a>
    </form>

    {{-- Liste --}}
    @forelse($tasks as $task)
        <div class="card-hover group flex items-start gap-4">

            {{-- Checkbox complétion --}}
            @if($task->status !== 'completed')
                <form method="POST" action="{{ route('tasks.complete', $task) }}" class="flex-shrink-0 mt-1">
                    @csrf @method('PATCH')
                    <button type="submit" class="w-5 h-5 rounded-full border-2 border-zinc-600 hover:border-emerald-400 transition-all"></button>
                </form>
            @else
                <div class="w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0 mt-1">
                    <span class="text-white text-xs">✓</span>
                </div>
            @endif

            {{-- Contenu --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap mb-1">
                    <span class="badge-{{ $task->priority }}">{{ strtoupper($task->priority) }}</span>
                    @if($task->category)
                        <span class="text-xs px-2 py-0.5 rounded bg-zinc-800 text-zinc-400">{{ $task->category->name }}</span>
                    @endif
                    @if($task->start_time)
                        <span class="text-xs font-mono text-zinc-500">{{ \Carbon\Carbon::parse($task->start_time)->format('H:i') }}</span>
                    @endif
                    <span class="text-xs text-zinc-600">{{ $task->scheduled_date->format('d/m/Y') }}</span>
                </div>
                <p class="font-medium {{ $task->status === 'completed' ? 'line-through text-zinc-500' : 'text-zinc-100' }}">
                    {{ $task->title }}
                </p>
                @if($task->description)
                    <p class="text-xs text-zinc-600 mt-0.5 truncate">{{ $task->description }}</p>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm">✏️</a>
                <form method="POST" action="{{ route('tasks.duplicate', $task) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" title="Dupliquer">📋</button>
                </form>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer cette tâche ?')">🗑️</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card text-center py-12">
            <p class="text-4xl mb-3">📭</p>
            <p class="text-zinc-400 font-medium">Aucune tâche trouvée</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary mt-4 inline-flex">+ Créer une tâche</a>
        </div>
    @endforelse

    {{-- Pagination --}}
    <div>{{ $tasks->links() }}</div>
</div>
@endsection