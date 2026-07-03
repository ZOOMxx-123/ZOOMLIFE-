@extends('layouts.app')
@section('title', 'Historique')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-zinc-100">📊 Historique des scores</h2>
        <a href="{{ route('logs.export.csv') }}" class="btn btn-secondary btn-sm">⬇️ Export CSV</a>
    </div>

    @forelse($logs as $log)
        <a href="{{ route('logs.show', $log->date->toDateString()) }}" class="card-hover flex items-center justify-between group">
            <div>
                <p class="font-medium text-zinc-200 capitalize">{{ $log->date->translatedFormat('l d F Y') }}</p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-zinc-500">{{ $log->tasks_completed }}/{{ $log->tasks_total }} tâches</span>
                    @if($log->mood)
                        <span class="text-xs">{{ match($log->mood) {
                            'excellent' => '😄', 'good' => '🙂', 'neutral' => '😐',
                            'difficult' => '😔', 'terrible' => '😞', default => ''
                        } }}</span>
                    @endif
                    <span class="text-xs text-zinc-600">+{{ $log->xp_gained_today }} XP</span>
                </div>
            </div>
            <div class="text-right">
                <span class="font-mono font-bold text-2xl {{ $log->score_color }}">{{ number_format($log->final_score, 1) }}</span>
                <p class="text-xs text-zinc-600">/20</p>
            </div>
        </a>
    @empty
        <div class="card text-center py-12">
            <p class="text-4xl mb-3">📭</p>
            <p class="text-zinc-400">Aucun historique disponible</p>
        </div>
    @endforelse

    <div>{{ $logs->links() }}</div>
</div>
@endsection