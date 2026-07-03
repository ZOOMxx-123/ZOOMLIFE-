@extends('layouts.app')
@section('title', 'Bilan du ' . \Carbon\Carbon::parse($log->date)->format('d/m/Y'))

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <a href="{{ route('logs.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
        <h2 class="font-bold text-zinc-100 capitalize">{{ $log->date->translatedFormat('l d F Y') }}</h2>
    </div>

    {{-- Score --}}
    <div class="card text-center">
        <p class="text-zinc-500 text-sm mb-2">Score final</p>
        <p class="font-mono font-bold text-5xl {{ $log->score_color }}">{{ number_format($log->final_score, 1) }}</p>
        <p class="text-zinc-600 text-sm">/ 20</p>
        @if($log->mood)
            <p class="mt-2">{{ match($log->mood) { 'excellent' => '😄 Excellent', 'good' => '🙂 Bien', 'neutral' => '😐 Neutre', 'difficult' => '😔 Difficile', 'terrible' => '😞 Terrible', default => '' } }}</p>
        @endif
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="card text-center">
            <p class="font-mono font-bold text-xl text-zinc-100">{{ $log->tasks_completed }}/{{ $log->tasks_total }}</p>
            <p class="text-xs text-zinc-500 mt-1">Tâches</p>
        </div>
        <div class="card text-center">
            <p class="font-mono font-bold text-xl text-amber-400">+{{ $log->xp_gained_today }}</p>
            <p class="text-xs text-zinc-500 mt-1">XP gagnés</p>
        </div>
        <div class="card text-center">
            <p class="font-mono font-bold text-xl text-zinc-100">{{ $log->energy_morning }}</p>
            <p class="text-xs text-zinc-500 mt-1">Énergie</p>
        </div>
    </div>

    {{-- Journal --}}
    @if($log->journal_positive || $log->journal_improvement || $log->journal_feeling)
        <div class="card space-y-4">
            <h3 class="font-bold text-zinc-100">📝 Journal</h3>
            @if($log->journal_positive)
                <div>
                    <p class="text-xs text-zinc-500 mb-1">✨ Ce qui s'est bien passé</p>
                    <p class="text-sm text-zinc-300">{{ $log->journal_positive }}</p>
                </div>
            @endif
            @if($log->journal_improvement)
                <div>
                    <p class="text-xs text-zinc-500 mb-1">🔧 À améliorer</p>
                    <p class="text-sm text-zinc-300">{{ $log->journal_improvement }}</p>
                </div>
            @endif
            @if($log->journal_feeling)
                <div>
                    <p class="text-xs text-zinc-500 mb-1">💭 Ressenti</p>
                    <p class="text-sm text-zinc-300">{{ $log->journal_feeling }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- Tâches du jour --}}
    @if($tasks->isNotEmpty())
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-3">Tâches du jour</h3>
            <div class="space-y-2">
                @foreach($tasks as $task)
                    <div class="flex items-center gap-3">
                        <span class="{{ $task->status === 'completed' ? 'text-emerald-400' : 'text-zinc-600' }}">
                            {{ $task->status === 'completed' ? '✅' : '○' }}
                        </span>
                        <span class="badge-{{ $task->priority }}">{{ $task->priority }}</span>
                        <span class="text-sm {{ $task->status === 'completed' ? 'text-zinc-400 line-through' : 'text-zinc-200' }}">{{ $task->title }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection