<div class="space-y-5">

    {{-- Titre --}}
    <div>
        <label class="label">Titre *</label>
        <input wire:model="title" type="text" class="input" placeholder="Nom de la tache..." autofocus>
        @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Priorite --}}
    <div>
        <label class="label">Priorite</label>
        <div class="grid grid-cols-4 gap-2">
            @foreach(['critical' => 'Critique', 'high' => 'Haute', 'medium' => 'Moyenne', 'low' => 'Basse'] as $val => $label)
                <button type="button" wire:click="$set('priority', '{{ $val }}')"
                        class="py-2.5 rounded-lg text-xs font-medium border-2 transition-all
                               {{ $priority === $val
                                   ? 'border-indigo-500 bg-indigo-500/10 text-indigo-400'
                                   : 'border-zinc-800 text-zinc-500 hover:border-zinc-600' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Type --}}
    <div>
        <label class="label">Type</label>
        <select wire:model="type" class="input">
            <option value="obligation">Obligation</option>
            <option value="meeting">Reunion</option>
            <option value="priority">Priorite</option>
            <option value="wellness">Bien-etre</option>
            <option value="routine">Routine</option>
        </select>
    </div>

    {{-- Categorie --}}
    <div>
        <label class="label">Categorie</label>
        <select wire:model="category_id" class="input">
            <option value="">Sans categorie</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Date --}}
    <div>
        <label class="label">Date</label>
        <input wire:model="date" type="date" class="input">
    </div>

    {{-- Horaires --}}
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="label">Heure debut</label>
            <input wire:model="start_time" type="time" class="input font-mono">
        </div>
        <div>
            <label class="label">Heure fin</label>
            <input wire:model="end_time" type="time" class="input font-mono">
        </div>
    </div>

    {{-- Duree --}}
    <div>
        <label class="label">Duree estimee (minutes)</label>
        <input wire:model="estimated_duration" type="number" min="5" step="5" class="input" placeholder="30">
    </div>

    {{-- Description --}}
    <div>
        <label class="label">Description (optionnelle)</label>
        <textarea wire:model="description" rows="3" class="input resize-none" placeholder="Notes..."></textarea>
    </div>

    {{-- Erreurs --}}
    @if($errors->any())
        <div class="bg-rose-500/10 border border-rose-500/20 rounded-lg p-3">
            @foreach($errors->all() as $error)
                <p class="text-rose-400 text-xs">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Bouton --}}
    <div class="flex gap-3 pt-2">
        <button wire:click="save" class="btn btn-primary flex-1 justify-center">
            {{ $taskId ? 'Enregistrer les modifications' : 'Creer la tache' }}
        </button>
    </div>
</div>