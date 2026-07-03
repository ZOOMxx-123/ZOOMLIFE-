@extends('layouts.app')
@section('title', 'Objectifs')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-zinc-100">🎯 Mes Objectifs</h2>
        <a href="{{ route('objectives.create') }}" class="btn btn-primary">+ Nouvel objectif</a>
    </div>

    @foreach([
        ['label' => '📅 Annuels',         'key' => 'yearly',  'data' => $yearly],
        ['label' => '🗓️ Mensuels',         'key' => 'monthly', 'data' => $monthly],
        ['label' => '📆 Hebdomadaires',    'key' => 'weekly',  'data' => $weekly],
    ] as $group)
        @if($group['data']->isNotEmpty())
            <div>
                <h3 class="text-sm font-semibold text-zinc-400 uppercase tracking-wider mb-3">{{ $group['label'] }}</h3>
                <div class="space-y-3">
                    @foreach($group['data'] as $obj)
                        @php $daysRemaining = (int) max(0, today()->diffInDays($obj->end_date, false)); @endphp
                        <div class="card-hover">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                        <span class="text-xs px-2 py-0.5 rounded-full {{ match($obj->status) {
                                            'achieved' => 'bg-emerald-500/10 text-emerald-400',
                                            'failed'   => 'bg-rose-500/10 text-rose-400',
                                            'paused'   => 'bg-zinc-700 text-zinc-400',
                                            default    => 'bg-indigo-500/10 text-indigo-400'
                                        } }}">{{ ucfirst($obj->status) }}</span>
                                        @if($daysRemaining <= 7 && $obj->status === 'active')
                                            <span class="text-xs text-amber-400">⚠️ {{ $daysRemaining }}j restants</span>
                                        @endif
                                    </div>
                                    <p class="font-medium text-zinc-100">{{ $obj->title }}</p>
                                    @if($obj->description)
                                        <p class="text-xs text-zinc-500 mt-0.5 truncate">{{ $obj->description }}</p>
                                    @endif
                                    <div class="mt-3">
                                        <div class="flex justify-between text-xs text-zinc-500 mb-1">
                                            <span>{{ $obj->progress_percentage }}%</span>
                                            <span>{{ $obj->start_date->format('d/m') }} → {{ $obj->end_date->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="h-2 bg-zinc-800 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-700 {{ $obj->progress_percentage >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}"
                                                 style="width: {{ min(100, $obj->progress_percentage) }}%"></div>
                                        </div>
                                        @if($obj->metric_type !== 'manual' && $obj->metric_target)
                                            <p class="text-xs text-zinc-600 mt-1">
                                                {{ number_format($obj->metric_current, 1) }} / {{ number_format($obj->metric_target, 1) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex gap-2 flex-shrink-0">
                                    <a href="{{ route('objectives.show', $obj) }}" class="btn btn-ghost btn-sm">👁️</a>
                                    <a href="{{ route('objectives.edit', $obj) }}" class="btn btn-ghost btn-sm">✏️</a>
                                    <form method="POST" action="{{ route('objectives.destroy', $obj) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Archiver cet objectif ?')">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach

    @if($yearly->isEmpty() && $monthly->isEmpty() && $weekly->isEmpty())
        <div class="card text-center py-12">
            <p class="text-4xl mb-3">🎯</p>
            <p class="text-zinc-400 font-medium">Aucun objectif actif</p>
            <a href="{{ route('objectives.create') }}" class="btn btn-primary mt-4 inline-flex">+ Créer un objectif</a>
        </div>
    @endif
</div>
@endsection