@extends('layouts.app')
@section('title', 'Rapport mensuel')

@section('content')
<div class="space-y-6">
    <h2 class="font-bold text-xl text-zinc-100">📊 Rapport — 30 derniers jours</h2>
    <div class="grid grid-cols-1 gap-3">
        @foreach($monthlyStats as $log)
            <div class="card flex items-center justify-between">
                <div>
                    <p class="font-medium text-zinc-200 capitalize">{{ $log->date->translatedFormat('l d F') }}</p>
                    <p class="text-xs text-zinc-500">{{ $log->tasks_completed }}/{{ $log->tasks_total }} tâches · {{ $log->xp_gained_today }} XP</p>
                </div>
                <span class="font-mono font-bold text-xl {{ $log->score_color }}">{{ number_format($log->final_score, 1) }}/20</span>
            </div>
        @endforeach
    </div>
</div>
@endsection