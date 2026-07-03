<div class="card overflow-x-auto">

    {{-- Navigation semaine --}}
    <div class="flex items-center justify-between mb-5">
        <button wire:click="previousWeek" class="btn btn-secondary btn-sm">
            Precedent
        </button>

        <div class="text-center">
            <p class="text-sm font-semibold text-zinc-200">
                Semaine du {{ \Carbon\Carbon::parse($currentWeekStart)->format('d/m/Y') }}
            </p>
            @if(!$isCurrentWeek)
                <button wire:click="goToCurrentWeek"
                        class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors mt-0.5">
                    Cette semaine
                </button>
            @endif
        </div>

        <button wire:click="nextWeek" class="btn btn-secondary btn-sm">
            Suivant
        </button>
    </div>

    @if($weekGrid->isEmpty())
        <div class="text-center py-10">
            <p class="text-zinc-500 text-sm mb-3">Aucune habitude active</p>
            <a href="{{ route('habits.create') }}" class="btn btn-primary btn-sm">
                + Creer une habitude
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm" style="min-width: 520px">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider pb-3 pr-4 w-40">
                            Habitude
                        </th>
                        @foreach($weekDays as $day)
                            <th class="text-center pb-3 px-1">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-xs font-semibold
                                                 {{ $day['is_today'] ? 'text-indigo-400' : 'text-zinc-400' }}">
                                        {{ $day['short'] }}
                                    </span>
                                    <span class="text-xs
                                                 {{ $day['is_today'] ? 'text-indigo-300 font-bold' : 'text-zinc-600' }}">
                                        {{ $day['day_num'] }}
                                    </span>
                                </div>
                            </th>
                        @endforeach
                        <th class="text-center pb-3 pl-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                            Streak
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($weekGrid as $row)
                        <tr class="border-b border-zinc-800/50 last:border-0">

                            {{-- Nom habitude --}}
                            <td class="py-3 pr-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-base">{{ $row['habit']->icon ?? 'OK' }}</span>
                                    <div class="min-w-0">
                                        <p class="text-zinc-100 font-medium text-sm truncate max-w-[110px]">
                                            {{ $row['habit']->title }}
                                        </p>
                                        @if($row['habit']->unit)
                                            <p class="text-xs text-zinc-600">
                                                {{ $row['habit']->target_count }} {{ $row['habit']->unit }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Cases jours --}}
                            @foreach($row['days'] as $day)
                                <td class="py-3 px-1 text-center">
                                    @if($day['scheduled'])
                                        <button
                                            wire:click="toggleHabit({{ $row['habit']->id }}, '{{ $day['date'] }}', '{{ $day['status'] }}')"
                                            @disabled($day['is_future'])
                                            title="{{ $day['is_future'] ? 'Jour futur' : ($day['status'] === 'done' ? 'Cliquer pour annuler' : 'Cliquer pour valider') }}"
                                            class="w-8 h-8 rounded-full inline-flex items-center justify-center transition-all duration-150 mx-auto text-xs font-bold border
                                                   {{ $day['is_future']
                                                       ? 'bg-zinc-900 border-zinc-800 text-zinc-700 cursor-not-allowed'
                                                       : ($day['status'] === 'done'
                                                           ? 'bg-emerald-500/20 border-emerald-500/40 text-emerald-400 hover:bg-emerald-500/30'
                                                           : ($day['status'] === 'missed'
                                                               ? 'bg-rose-500/10 border-rose-500/30 text-rose-400 hover:bg-rose-500/20'
                                                               : 'bg-zinc-800 border-zinc-700 text-zinc-500 hover:border-zinc-500 hover:text-zinc-300')) }}">
                                            @if($day['is_future'])
                                                ·
                                            @elseif($day['status'] === 'done')
                                                ✓
                                            @elseif($day['status'] === 'missed')
                                                ✗
                                            @else
                                                ○
                                            @endif
                                        </button>
                                    @else
                                        <span class="text-zinc-800 text-lg">—</span>
                                    @endif
                                </td>
                            @endforeach

                            {{-- Streak --}}
                            <td class="py-3 pl-3 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="font-mono font-bold text-amber-400 text-base">
                                        {{ $row['habit']->streak_current }}
                                    </span>
                                    @if($row['habit']->streak_max > 0)
                                        <span class="text-xs text-zinc-700 leading-none">
                                            / {{ $row['habit']->streak_max }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>