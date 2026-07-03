@extends('layouts.app')
@section('title', 'Journal')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-xl text-zinc-100">Journal Personnel</h2>
            <p class="text-sm text-zinc-500 mt-0.5">Bilan quotidien et introspection</p>
        </div>
        <a href="{{ route('logs.export.csv') }}" class="btn btn-secondary btn-sm">
            Exporter CSV
        </a>
    </div>

    {{-- Composant journal --}}
    @livewire('journal.daily-journal')

</div>
@endsection