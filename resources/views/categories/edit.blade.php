@extends('layouts.app')
@section('title', 'Modifier catégorie')

@section('content')
<div class="max-w-md mx-auto">
    <div class="card">
        <h2 class="font-bold text-lg text-zinc-100 mb-6">✏️ Modifier la catégorie</h2>
        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Nom *</label>
                <input name="name" type="text" class="input" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Icône</label>
                    <input name="icon" type="text" class="input" value="{{ old('icon', $category->icon) }}">
                </div>
                <div>
                    <label class="label">Couleur</label>
                    <input name="color" type="color" class="input h-10 p-1 cursor-pointer" value="{{ old('color', $category->color) }}">
                </div>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="2" class="input resize-none">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection