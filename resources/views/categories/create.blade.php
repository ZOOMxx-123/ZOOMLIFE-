@extends('layouts.app')
@section('title', 'Nouvelle catégorie')

@section('content')
<div class="max-w-md mx-auto">
    <div class="card">
        <h2 class="font-bold text-lg text-zinc-100 mb-6">🏷️ Nouvelle catégorie</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Nom *</label>
                <input name="name" type="text" class="input" value="{{ old('name') }}" required placeholder="Travail, Sport...">
                @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Icône</label>
                    <input name="icon" type="text" class="input" value="{{ old('icon', '📁') }}" placeholder="📁">
                </div>
                <div>
                    <label class="label">Couleur</label>
                    <input name="color" type="color" class="input h-10 p-1 cursor-pointer" value="{{ old('color', '#6366f1') }}">
                </div>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="2" class="input resize-none" placeholder="Description optionnelle...">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Créer</button>
            </div>
        </form>
    </div>
</div>
@endsection