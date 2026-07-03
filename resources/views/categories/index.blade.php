@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-zinc-100">Categories</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Nouvelle categorie</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categories as $cat)
            <div class="card group">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg font-bold text-white"
                             style="background-color: {{ $cat->color ?? '#6366f1' }}">
                            {{ $cat->icon ?? '#' }}
                        </div>
                        <div>
                            <p class="font-medium text-zinc-100">{{ $cat->name }}</p>
                            <p class="text-xs text-zinc-500">{{ $cat->tasks_count }} tache(s)</p>
                        </div>
                    </div>
                    @if(!$cat->is_system)
                        <div class="flex gap-1">
                            <a href="{{ route('categories.edit', $cat) }}" class="btn btn-ghost btn-sm">Editer</a>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">X</button>
                            </form>
                        </div>
                    @else
                        <span class="text-xs text-zinc-600 px-2 py-1 bg-zinc-800 rounded">Systeme</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 card text-center py-10">
                <p class="text-zinc-600">Aucune categorie</p>
            </div>
        @endforelse
    </div>
</div>
@endsection