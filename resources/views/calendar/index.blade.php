@extends('layouts.app')
@section('title', 'Calendrier')

@section('content')
<div class="space-y-4">
    <h2 class="font-bold text-xl text-zinc-100">Calendrier</h2>
    @livewire('calendar.month-calendar', ['year' => $year, 'month' => $month])
</div>
@endsection