@extends('layouts.app')
@section('title', 'Nouvel objectif')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card">
        <h2 class="font-display font-bold text-lg text-zinc-100 mb-6">🎯 Nouvel objectif</h2>

        <form method="POST" action="{{ route('objectives.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="label">Titre *</label>
                <input name="title" type="text" class="input" value="{{ old('title') }}"
                       placeholder="Apprendre Laravel..." required>
                @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="2" class="input resize-none"
                          placeholder="Détails de l'objectif...">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Période *</label>
                    <select name="timeframe" class="input" required>
                        <option value="weekly"  {{ old('timeframe') === 'weekly'  ? 'selected' : '' }}>Hebdomadaire</option>
                        <option value="monthly" {{ old('timeframe') === 'monthly' ? 'selected' : '' }}>Mensuel</option>
                        <option value="yearly"  {{ old('timeframe') === 'yearly'  ? 'selected' : '' }}>Annuel</option>
                    </select>
                </div>
                <div>
                    <label class="label">Type de métrique</label>
                    <select name="metric_type" class="input">
                        <option value="manual"     {{ old('metric_type') === 'manual'     ? 'selected' : '' }}>Manuel</option>
                        <option value="percentage" {{ old('metric_type') === 'percentage' ? 'selected' : '' }}>Pourcentage</option>
                        <option value="count"      {{ old('metric_type') === 'count'      ? 'selected' : '' }}>Compteur</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Date début *</label>
                    <input name="start_date" type="date" class="input"
                           value="{{ old('start_date', now()->toDateString()) }}" required>
                </div>
                <div>
                    <label class="label">Date fin *</label>
                    <input name="end_date" type="date" class="input"
                           value="{{ old('end_date', now()->addMonth()->toDateString()) }}" required>
                </div>
            </div>

            <div>
                <label class="label">Cible (optionnel)</label>
                <input name="metric_target" type="number" step="0.01" class="input"
                       value="{{ old('metric_target') }}" placeholder="Ex: 100 (livres), 10 (kg)...">
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('objectives.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Créer l'objectif</button>
            </div>
        </form>
    </div>
</div>
@endsection