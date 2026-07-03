@extends('layouts.app')
@section('title', 'Planning')

@section('content')
<div class="space-y-4">

    {{-- Navigation date --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('planning.index', ['date' => \Carbon\Carbon::parse($date)->subDay()->toDateString()]) }}"
           class="btn btn-secondary">Precedent</a>

        <div class="text-center">
            <h2 class="font-bold text-zinc-100 capitalize">
                {{ \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}
            </h2>
            @if($date === now()->toDateString())
                <span class="text-xs text-indigo-400">Aujourd'hui</span>
            @endif
        </div>

        <a href="{{ route('planning.index', ['date' => \Carbon\Carbon::parse($date)->addDay()->toDateString()]) }}"
           class="btn btn-secondary">Suivant</a>
    </div>

    {{-- Bouton rapide aller a aujourd'hui --}}
    @if($date !== now()->toDateString())
        <div class="text-center">
            <a href="{{ route('planning.index') }}" class="btn btn-ghost btn-sm">Aller a aujourd'hui</a>
        </div>
    @endif

    {{-- Alerte surcharge --}}
    @livewire('dashboard.overload-alert', key($date))

    {{-- Timeline --}}
    @livewire('planning.day-timeline', ['date' => $date], key('timeline-'.$date))

</div>
@endsection