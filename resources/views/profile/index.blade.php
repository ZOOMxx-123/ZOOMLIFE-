@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Carte profil --}}
    <div class="card text-center">
        <div class="w-16 h-16 rounded-full bg-indigo-500/20 flex items-center justify-center text-3xl mx-auto mb-3 border border-indigo-500/30">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>
        <h2 class="font-bold text-xl text-zinc-100">{{ auth()->user()->name }}</h2>
        <p class="text-zinc-500 text-sm mt-0.5">{{ auth()->user()->email }}</p>
        <p class="text-xs text-zinc-600 mt-1">Membre depuis {{ auth()->user()->created_at->translatedFormat('d F Y') }}</p>

        @php
    $user          = auth()->user();
    $badgesCount   = $user->badges()->count();
    $tasksCount    = $user->tasks()->where('status','completed')->count();
@endphp

<div class="flex justify-center gap-8 mt-5">
    <div class="text-center">
        <p class="font-mono font-bold text-amber-400 text-2xl">{{ $user->level }}</p>
        <p class="text-xs text-zinc-500 mt-0.5">Niveau</p>
    </div>
    <div class="text-center">
        <p class="font-mono font-bold text-indigo-400 text-2xl">{{ number_format($user->xp) }}</p>
        <p class="text-xs text-zinc-500 mt-0.5">XP Total</p>
    </div>
    <div class="text-center">
        <p class="font-mono font-bold text-emerald-400 text-2xl">{{ $badgesCount }}</p>
        <p class="text-xs text-zinc-500 mt-0.5">Badges</p>
    </div>
    <div class="text-center">
        <p class="font-mono font-bold text-rose-400 text-2xl">{{ $tasksCount }}</p>
        <p class="text-xs text-zinc-500 mt-0.5">Taches</p>
    </div>
</div>
    </div>

    {{-- Badges --}}
    @php $badges = auth()->user()->badges()->get(); @endphp
    @if($badges->isNotEmpty())
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-4">🏆 Mes Badges</h3>
            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                @foreach($badges as $badge)
                    <div class="text-center p-3 bg-zinc-800 rounded-xl border border-zinc-700 hover:border-zinc-600 transition-all" title="{{ $badge->description }}">
                        <p class="text-2xl mb-1">🏅</p>
                        <p class="text-xs font-medium text-zinc-300">{{ $badge->name }}</p>
                        <p class="text-xs mt-0.5 {{ match($badge->rarity) {
                            'legendary' => 'text-amber-400',
                            'epic'      => 'text-violet-400',
                            'rare'      => 'text-sky-400',
                            default     => 'text-zinc-500'
                        } }}">{{ ucfirst($badge->rarity) }}</p>
                        <p class="text-xs text-zinc-600 mt-0.5">{{ $badge->pivot->earned_at ? \Carbon\Carbon::parse($badge->pivot->earned_at)->format('d/m/Y') : '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Modifier le profil --}}
    <div class="card">
        <h3 class="font-bold text-zinc-100 mb-4">⚙️ Informations</h3>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PATCH')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Nom</label>
                    <input name="name" type="text" class="input" value="{{ old('name', auth()->user()->name) }}">
                </div>
                <div>
                    <label class="label">Email</label>
                    <input name="email" type="email" class="input" value="{{ old('email', auth()->user()->email) }}">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Fuseau horaire</label>
                    <select name="timezone" class="input">
                        @foreach(['Africa/Casablanca','Europe/Paris','Europe/London','America/New_York','Asia/Dubai'] as $tz)
                            <option value="{{ $tz }}" {{ auth()->user()->timezone === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Thème</label>
                    <select name="theme_preference" class="input">
                        @foreach(['dark' => '🌙 Sombre', 'light' => '☀️ Clair', 'system' => '💻 Système'] as $val => $label)
                            <option value="{{ $val }}" {{ auth()->user()->theme_preference === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="label">Objectif score quotidien (/20)</label>
                <input name="daily_goal_score" type="number" min="1" max="20" class="input" value="{{ auth()->user()->daily_goal_score }}">
            </div>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </form>
    </div>

    {{-- Mot de passe --}}
    <div class="card">
        <h3 class="font-bold text-zinc-100 mb-4">🔒 Changer le mot de passe</h3>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Mot de passe actuel</label>
                <input name="current_password" type="password" class="input" autocomplete="current-password">
                @error('current_password') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Nouveau mot de passe</label>
                <input name="password" type="password" class="input" autocomplete="new-password">
                @error('password') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Confirmer</label>
                <input name="password_confirmation" type="password" class="input">
            </div>
            <button type="submit" class="btn btn-primary">🔒 Changer</button>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="card border border-rose-500/20">
        <h3 class="font-bold text-rose-400 mb-2">⚠️ Zone dangereuse</h3>
        <p class="text-sm text-zinc-500 mb-4">Ces actions sont irréversibles.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">↪ Se déconnecter</button>
        </form>
    </div>

</div>
@endsection