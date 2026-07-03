@extends('layouts.app')
@section('title', 'Analytics')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-zinc-100">📊 Analytics</h2>
        <div class="flex gap-2">
            <a href="{{ route('analytics.weekly') }}" class="btn btn-ghost btn-sm">7 jours</a>
            <a href="{{ route('analytics.monthly') }}" class="btn btn-ghost btn-sm">30 jours</a>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card text-center">
            <p class="text-2xl mb-1">📈</p>
            <p class="font-mono font-bold text-2xl text-zinc-100">{{ $kpis['avg_score_7'] }}<span class="text-sm text-zinc-500">/20</span></p>
            <p class="text-xs text-zinc-500 mt-1">Score moy. 7j</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl mb-1">📊</p>
            <p class="font-mono font-bold text-2xl text-zinc-100">{{ $kpis['avg_score_30'] }}<span class="text-sm text-zinc-500">/20</span></p>
            <p class="text-xs text-zinc-500 mt-1">Score moy. 30j</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl mb-1">✅</p>
            <p class="font-mono font-bold text-2xl text-zinc-100">{{ $kpis['total_tasks'] }}</p>
            <p class="text-xs text-zinc-500 mt-1">Tâches complétées</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl mb-1">🏆</p>
            <p class="font-mono font-bold text-2xl text-amber-400">{{ $kpis['total_badges'] }}</p>
            <p class="text-xs text-zinc-500 mt-1">Badges obtenus</p>
        </div>
    </div>

    {{-- Stats supplémentaires --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="card text-center">
            <p class="text-2xl mb-1">🔥</p>
            <p class="font-mono font-bold text-2xl text-orange-400">{{ $kpis['best_streak'] }}</p>
            <p class="text-xs text-zinc-500 mt-1">Meilleur streak</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl mb-1">⚡</p>
            <p class="font-mono font-bold text-2xl text-indigo-400">{{ number_format($kpis['total_xp']) }}</p>
            <p class="text-xs text-zinc-500 mt-1">XP Total</p>
        </div>
        @if($kpis['best_day'])
            <div class="card text-center">
                <p class="text-2xl mb-1">⭐</p>
                <p class="font-mono font-bold text-2xl text-amber-400">{{ number_format($kpis['best_day']->final_score, 1) }}</p>
                <p class="text-xs text-zinc-500 mt-1">Meilleur score ({{ $kpis['best_day']->date->format('d/m') }})</p>
            </div>
        @endif
    </div>

    {{-- Insights --}}
    @if(!empty($insights))
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-4">💡 Insights personnalisés</h3>
            <div class="space-y-3">
                @foreach($insights as $insight)
                    <div class="flex items-start gap-3 p-3 bg-zinc-800/50 rounded-lg">
                        <span class="text-lg">{{ match($insight['icon'] ?? '') {
                            'clock' => '⏰', 'arrow-trending-down' => '📉',
                            'trophy' => '🏆', 'fire' => '🔥', default => '💡'
                        } }}</span>
                        <p class="text-sm text-zinc-300 leading-relaxed">{{ $insight['message'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Graphiques --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-4">📈 Score — 30 jours</h3>
            <canvas id="scoreChart30" height="120"></canvas>
        </div>
        <div class="card">
            <h3 class="font-bold text-zinc-100 mb-4">🍩 Répartition par catégorie</h3>
            <canvas id="categoryChart" height="120"></canvas>
        </div>
    </div>

    <div class="card">
        <h3 class="font-bold text-zinc-100 mb-4">📊 Planifiées vs Complétées (par semaine)</h3>
        <canvas id="weeklyChart" height="80"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/analytics/chart-data?days=30')
        .then(r => r.json())
        .then(data => {
            const gridColor  = '#27272a';
            const tickColor  = '#71717a';

            // Score 30j
            if (data.scores && data.scores.length) {
                new Chart(document.getElementById('scoreChart30'), {
                    type: 'line',
                    data: {
                        labels:   data.scores.map(s => s.date),
                        datasets: [{
                            label: 'Score /20', data: data.scores.map(s => s.score),
                            borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)',
                            borderWidth: 2, tension: 0.4, fill: true,
                            pointBackgroundColor: '#6366f1', pointRadius: 3,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { min: 0, max: 20, ticks: { color: tickColor }, grid: { color: gridColor } },
                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        }
                    }
                });
            }

            // Catégories
            if (data.by_category && data.by_category.length) {
                new Chart(document.getElementById('categoryChart'), {
                    type: 'doughnut',
                    data: {
                        labels:   data.by_category.map(c => c.name),
                        datasets: [{
                            data: data.by_category.map(c => c.count),
                            backgroundColor: data.by_category.map(c => (c.color || '#6366f1') + '99'),
                            borderColor:     data.by_category.map(c => c.color || '#6366f1'),
                            borderWidth: 2,
                        }]
                    },
                    options: { plugins: { legend: { labels: { color: tickColor } } } }
                });
            }

            // Hebdo
            if (data.weekly && data.weekly.length) {
                new Chart(document.getElementById('weeklyChart'), {
                    type: 'bar',
                    data: {
                        labels: data.weekly.map(w => 'S.' + String(w.week).slice(-2)),
                        datasets: [
                            { label: 'Planifiées', data: data.weekly.map(w => w.total),
                              backgroundColor: 'rgba(99,102,241,0.3)', borderColor: '#6366f1', borderWidth: 1 },
                            { label: 'Complétées', data: data.weekly.map(w => w.completed),
                              backgroundColor: 'rgba(16,185,129,0.3)', borderColor: '#10b981', borderWidth: 1 },
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { labels: { color: tickColor } } },
                        scales: {
                            y: { ticks: { color: tickColor }, grid: { color: gridColor } },
                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        }
                    }
                });
            }
        }).catch(e => console.error('Chart error:', e));
});
</script>
@endsection