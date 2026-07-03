@extends('layouts.app')
@section('title', 'Nouvelle habitude')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card">
        <h2 class="font-display font-bold text-lg text-zinc-100 mb-6">🌱 Nouvelle habitude</h2>

        <form method="POST" action="{{ route('habits.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="label">Titre *</label>
                <input name="title" type="text" class="input" value="{{ old('title') }}"
                       placeholder="Boire 2L d'eau..." required>
                @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Icône</label>
                    <input name="icon" type="text" class="input" value="{{ old('icon', '✅') }}"
                           placeholder="✅">
                </div>
                <div>
                    <label class="label">Couleur</label>
                    <input name="color" type="color" class="input h-10 p-1 cursor-pointer"
                           value="{{ old('color', '#6366f1') }}">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Objectif / jour</label>
                    <input name="target_count" type="number" min="1" class="input"
                           value="{{ old('target_count', 1) }}">
                </div>
                <div>
                    <label class="label">Unité</label>
                    <input name="unit" type="text" class="input" value="{{ old('unit') }}"
                           placeholder="verres, km, pages...">
                </div>
            </div>

            <div>
                <label class="label">Jours de pratique *</label>
                <div class="flex gap-2 flex-wrap">
                    @foreach(['0' => 'Dim', '1' => 'Lun', '2' => 'Mar', '3' => 'Mer', '4' => 'Jeu', '5' => 'Ven', '6' => 'Sam'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="frequency[]" value="{{ $val }}"
                                   class="sr-only peer"
                                   {{ in_array($val, old('frequency', ['1','2','3','4','5'])) ? 'checked' : '' }}>
                            <span class="inline-flex items-center justify-center w-12 h-10 rounded-lg text-sm font-medium border-2 transition-all
                                         border-zinc-800 text-zinc-500 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 peer-checked:text-indigo-400">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('frequency') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="2" class="input resize-none"
                          placeholder="Notes optionnelles...">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('habits.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Créer l'habitude</button>
            </div>
        </form>
    </div>
</div>
@endsection