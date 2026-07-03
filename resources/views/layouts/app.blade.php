<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZOOMLIFE — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-zinc-950 text-zinc-50 antialiased"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="flex-shrink-0 w-56 bg-zinc-900 border-r border-zinc-800 flex flex-col"
           :class="sidebarOpen ? 'flex' : 'hidden lg:flex'">

        <div class="p-4 border-b border-zinc-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="text-indigo-400 text-xl">⚡</span>
                <span class="font-bold text-lg text-gradient">ZOOMLIFE</span>
            </a>
        </div>

        <div class="px-3 py-3 border-b border-zinc-800">
            @livewire('gamification.xp-bar')
        </div>

        <nav class="flex-1 overflow-y-auto px-2 py-3 space-y-0.5">
            @php
                $links = [
                    ['route' => 'dashboard',       'label' => 'Dashboard'],
                    ['route' => 'planning.index',   'label' => 'Planning'],
                    ['route' => 'tasks.index',      'label' => 'Taches'],
                    ['route' => 'habits.index',     'label' => 'Habitudes'],
                    ['route' => 'objectives.index', 'label' => 'Objectifs'],
                    ['route' => 'analytics.index',  'label' => 'Analytics'],
                    ['route' => 'journal.index',    'label' => 'Journal'],
                    ['route' => 'calendar.index',   'label' => 'Calendrier'],
                    ['route' => 'categories.index', 'label' => 'Categories'],
                    ['route' => 'profile.index',    'label' => 'Profil'],
                ];
            @endphp
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="nav-link {{ request()->routeIs(explode('.', $link['route'])[0].'.*') || request()->routeIs($link['route']) ? 'active' : '' }}">
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-t border-zinc-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-indigo-500/20 flex items-center justify-center text-xs text-indigo-400 font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="text-xs text-zinc-400 truncate max-w-[90px]">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-zinc-500 hover:text-rose-400 transition-colors text-sm">Sortir</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        <header class="bg-zinc-900/80 backdrop-blur-sm border-b border-zinc-800 px-4 py-3 flex items-center justify-between flex-shrink-0">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = !sidebarOpen" class="text-zinc-400 hover:text-zinc-200 lg:hidden">
            ☰
        </button>
        <h1 class="font-bold text-zinc-100">@yield('title', 'Dashboard')</h1>
    </div>

    <div class="flex items-center gap-3">

        {{-- Niveau + XP --}}
        <div class="hidden sm:flex items-center gap-2 bg-zinc-800/80 border border-zinc-700/50 px-3 py-1.5 rounded-xl">
            <div class="flex items-center gap-1.5">
                <span class="text-xs font-bold text-amber-400">Niv.{{ auth()->user()->level }}</span>
                <span class="text-zinc-600">·</span>
                <span class="text-xs text-zinc-400">{{ number_format(auth()->user()->xp) }} XP</span>
            </div>

            {{-- Mini barre XP --}}
            @php
                $xpRequired = auth()->user()->level * 150;
                $xpPrevious = (auth()->user()->level - 1) * 150;
                $xpCurrent  = auth()->user()->xp - $xpPrevious;
                $xpNeeded   = $xpRequired - $xpPrevious;
                $pct        = $xpNeeded > 0 ? min(100, round(($xpCurrent / $xpNeeded) * 100)) : 100;
            @endphp
            <div class="w-20 h-1.5 bg-zinc-700 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-amber-500 to-amber-300 rounded-full transition-all duration-500"
                     style="width: {{ $pct }}%"></div>
            </div>
            <span class="text-xs text-zinc-600">{{ $pct }}%</span>
        </div>

        {{-- Notifications --}}
        @livewire('notifications.toast-container')

    </div>
</header>

        @if(session('success'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 4000)"
                 x-transition
                 class="mx-4 mt-3 px-4 py-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-lg text-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="ml-4 text-emerald-600 hover:text-emerald-400">X</button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition
                 class="mx-4 mt-3 px-4 py-3 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-lg text-sm flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="ml-4">X</button>
            </div>
        @endif

        <main class="flex-1 overflow-y-auto p-4 lg:p-6">
            @yield('content')
        </main>

        <nav class="lg:hidden bg-zinc-900 border-t border-zinc-800 px-2 py-2 flex justify-around">
            <a href="{{ route('dashboard') }}"       class="flex flex-col items-center gap-0.5 text-xs {{ request()->routeIs('dashboard') ? 'text-indigo-400' : 'text-zinc-500' }}">Home</a>
            <a href="{{ route('planning.index') }}"  class="flex flex-col items-center gap-0.5 text-xs {{ request()->routeIs('planning.*') ? 'text-indigo-400' : 'text-zinc-500' }}">Plan</a>
            <a href="{{ route('habits.index') }}"    class="flex flex-col items-center gap-0.5 text-xs {{ request()->routeIs('habits.*') ? 'text-indigo-400' : 'text-zinc-500' }}">Habits</a>
            <a href="{{ route('analytics.index') }}" class="flex flex-col items-center gap-0.5 text-xs {{ request()->routeIs('analytics.*') ? 'text-indigo-400' : 'text-zinc-500' }}">Stats</a>
            <a href="{{ route('journal.index') }}"   class="flex flex-col items-center gap-0.5 text-xs {{ request()->routeIs('journal.*') ? 'text-indigo-400' : 'text-zinc-500' }}">Journal</a>
        </nav>
    </div>
</div>

@livewire('gamification.level-up-modal')

@livewireScripts

<script>
    // S'assurer qu'Alpine est bien initialise apres Livewire
    document.addEventListener('livewire:navigated', () => {
        if (window.Alpine) {
            window.Alpine.initTree(document.body);
        }
    });
</script>

</body>
</html>