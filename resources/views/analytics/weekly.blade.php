@extends('layouts.app')
@section('title', 'Rapport hebdomadaire')
@section('content')
<div class="space-y-6">
    <h2 class="font-display font-bold text-xl text-zinc-100">📅 Rapport — 7 derniers jours</h2>
    <div class="grid grid-cols-1 gap-4">
        @foreach($weeklyStats as $log)
            <div class="card flex items-center justify-between">
                <div>
                    <p class="font-medium text-zinc-200">{{ $log->date->translatedFormat('l d F') }}</p>
                    <p class="text-xs text-zinc-500">{{ $log->tasks_completed }}/{{ $log->tasks_total }} tâches · {{ $log->mood ?? 'humeur non renseignée' }}</p>
                </div>
                <div class="text-right">
                    <span class="font-mono font-bold text-2xl {{ $log->score_color }}">{{ number_format($log->final_score, 1) }}</span>
                    <p class="text-xs text-zinc-600">/20</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection