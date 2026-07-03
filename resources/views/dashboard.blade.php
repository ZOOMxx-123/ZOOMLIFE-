@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Row 1 : Widgets --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @livewire('dashboard.score-widget')
        @livewire('dashboard.today-progress-widget')
        @livewire('dashboard.energy-widget', ['compact' => false])
        @livewire('dashboard.streak-highlights')
    </div>

    {{-- Alerte surcharge --}}
    @livewire('dashboard.overload-alert')

    {{-- Row 2 --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Taches + Habitudes --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Taches du jour --}}
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-zinc-100">Taches du jour</h2>
                    <a href="{{ route('planning.index') }}" class="btn btn-ghost btn-sm">Voir planning</a>
                </div>
                @php
                    $todayTasks = auth()->user()->tasks()
                        ->with('category')
                        ->where('scheduled_date', today())
                        ->orderBy('position')
                        ->orderBy('start_time')
                        ->get();
                @endphp
                @forelse($todayTasks as $task)
                    <div class="flex items-center gap-3 py-2 border-b border-zinc-800 last:border-0">
                        <form method="POST" action="{{ route('tasks.complete', $task) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="w-5 h-5 rounded-full border-2 flex-shrink-0 transition-all
                                           {{ $task->status === 'completed'
                                               ? 'bg-emerald-500 border-emerald-500'
                                               : 'border-zinc-600 hover:border-emerald-400' }}">
                            </button>
                        </form>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium {{ $task->status === 'completed' ? 'line-through text-zinc-500' : 'text-zinc-200' }}">
                                {{ $task->title }}
                            </p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="badge-{{ $task->priority }}">{{ $task->priority }}</span>
                                @if($task->start_time)
                                    <span class="text-xs text-zinc-600 font-mono">
                                        {{ \Carbon\Carbon::parse($task->start_time)->format('H:i') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        @if($task->status === 'completed' && $task->xp_earned > 0)
                            <span class="text-xs text-amber-400 font-mono flex-shrink-0">+{{ $task->xp_earned }} XP</span>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-6">
                        <p class="text-zinc-600 text-sm">Aucune tache aujourd'hui</p>
                        <a href="{{ route('planning.index') }}" class="btn btn-primary btn-sm mt-2 inline-flex">
                            + Ajouter
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Habitudes du jour --}}
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-zinc-100">Habitudes du jour</h2>
                    <a href="{{ route('habits.index') }}" class="btn btn-ghost btn-sm">Voir tout</a>
                </div>
                @php
                    $todayHabits = auth()->user()->habits()->active()->get();
                @endphp
                @forelse($todayHabits as $habit)
                    @php
                        $log  = $habit->logForDate(today()->toDateString());
                        $done = $log?->status === 'done';
                    @endphp
                    <div class="flex items-center justify-between py-2 border-b border-zinc-800 last:border-0">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">{{ $habit->icon ?? 'H' }}</span>
                            <div>
                                <p class="text-sm font-medium {{ $done ? 'line-through text-zinc-500' : 'text-zinc-200' }}">
                                    {{ $habit->title }}
                                </p>
                                <p class="text-xs text-zinc-600">{{ $habit->streak_current }} jours</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('habits.log', $habit) }}">
                            @csrf
                            <input type="hidden" name="date" value="{{ today()->toDateString() }}">
                            <input type="hidden" name="status" value="{{ $done ? 'missed' : 'done' }}">
                            <button type="submit"
                                    class="w-8 h-8 rounded-full flex items-center justify-center transition-all text-sm
                                           {{ $done
                                               ? 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30'
                                               : 'bg-zinc-800 text-zinc-600 hover:bg-zinc-700' }}">
                                {{ $done ? '✓' : '○' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <p class="text-zinc-600 text-sm">Aucune habitude active</p>
                        <a href="{{ route('habits.create') }}" class="btn btn-primary btn-sm mt-2 inline-flex">
                            + Creer
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Insights uniquement --}}
        <div class="space-y-4">
            @livewire('dashboard.insights-panel')
        </div>
    </div>

    {{-- Graphique --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-zinc-100">Evolution du score — 30 jours</h2>
            <a href="{{ route('analytics.index') }}" class="btn btn-ghost btn-sm">Analytics</a>
        </div>
        <canvas id="scoreChart" height="80"></canvas>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/analytics/chart-data?days=30')
        .then(r => r.json())
        .then(data => {
            if (!data.scores || !data.scores.length) return;
            new Chart(document.getElementById('scoreChart'), {
                type: 'line',
                data: {
                    labels:   data.scores.map(s => s.date),
                    datasets: [{
                        label: 'Score /20',
                        data:  data.scores.map(s => s.score),
                        borderColor:     '#6366f1',
                        backgroundColor: 'rgba(99,102,241,0.1)',
                        borderWidth: 2, tension: 0.4, fill: true,
                        pointBackgroundColor: '#6366f1', pointRadius: 3,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: 0, max: 20, ticks: { color: '#71717a' }, grid: { color: '#27272a' } },
                        x: { ticks: { color: '#71717a' }, grid: { color: '#27272a' } },
                    }
                }
            });
        }).catch(() => {});
});
</script>
@endsection