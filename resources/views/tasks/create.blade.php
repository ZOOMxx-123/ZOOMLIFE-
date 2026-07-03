@extends('layouts.app')
@section('title', 'Nouvelle tâche')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-bold text-lg text-zinc-100">✅ Nouvelle tâche</h2>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
        </div>

        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="label">Titre *</label>
                <input name="title" type="text" class="input" value="{{ old('title') }}" required autofocus placeholder="Nom de la tâche...">
                @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="3" class="input resize-none" placeholder="Notes optionnelles...">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Priorité *</label>
                    <select name="priority" class="input" required>
                        @foreach(['critical' => '🔴 Critique', 'high' => '🟠 Haute', 'medium' => '🔵 Moyenne', 'low' => '🟢 Basse'] as $val => $label)
                            <option value="{{ $val }}" {{ old('priority', 'medium') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Type *</label>
                    <select name="type" class="input" required>
                        @foreach(['obligation' => 'Obligation', 'meeting' => 'Réunion', 'priority' => 'Priorité', 'wellness' => 'Bien-être', 'routine' => 'Routine'] as $val => $label)
                            <option value="{{ $val }}" {{ old('type', 'obligation') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Catégorie</label>
                    <select name="category_id" class="input">
                        <option value="">Sans catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Date *</label>
                    <input name="scheduled_date" type="date" class="input" value="{{ old('scheduled_date', $date) }}" required>
                    @error('scheduled_date') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="label">Début</label>
                    <input name="start_time" type="time" class="input font-mono" value="{{ old('start_time') }}">
                </div>
                <div>
                    <label class="label">Fin</label>
                    <input name="end_time" type="time" class="input font-mono" value="{{ old('end_time') }}">
                </div>
                <div>
                    <label class="label">Durée (min)</label>
                    <input name="estimated_duration" type="number" min="5" step="5" class="input" value="{{ old('estimated_duration') }}" placeholder="30">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1 justify-center">Créer la tâche</button>
            </div>
        </form>
    </div>
</div>
@endsection