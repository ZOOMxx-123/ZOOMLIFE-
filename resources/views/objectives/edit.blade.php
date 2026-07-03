@extends('layouts.app')
@section('title', 'Modifier — ' . $objective->title)

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card">
        <h2 class="font-display font-bold text-lg text-zinc-100 mb-6">✏️ Modifier l'objectif</h2>

        <form method="POST" action="{{ route('objectives.update', $objective) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="label">Titre *</label>
                <input name="title" type="text" class="input"
                       value="{{ old('title', $objective->title) }}" required>
            </div>

            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="2" class="input resize-none">{{ old('description', $objective->description) }}</textarea>
            </div>

            <div>
                <label class="label">Progression (%) *</label>
                <div x-data="{ val: {{ old('progress_percentage', $objective->progress_percentage) }} }" class="space-y-2">
                    <input type="range" name="progress_percentage" min="0" max="100"
                           x-model="val" class="w-full accent-indigo-500">
                    <div class="flex justify-between text-xs text-zinc-500">
                        <span>0%</span>
                        <span class="text-indigo-400 font-mono font-bold" x-text="val + '%'"></span>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            @if($objective->metric_type !== 'manual')
                <div>
                    <label class="label">Valeur actuelle</label>
                    <input name="metric_current" type="number" step="0.01" class="input"
                           value="{{ old('metric_current', $objective->metric_current) }}">
                </div>
            @endif

            <div>
                <label class="label">Statut</label>
                <select name="status" class="input">
                    @foreach(['active' => 'Actif', 'achieved' => 'Atteint ✅', 'paused' => 'En pause', 'failed' => 'Échoué'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $objective->status) === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label">Date fin</label>
                <input name="end_date" type="date" class="input"
                       value="{{ old('end_date', $objective->end_date->toDateString()) }}">
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('objectives.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection