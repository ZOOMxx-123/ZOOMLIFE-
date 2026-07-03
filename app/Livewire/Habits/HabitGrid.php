<?php

declare(strict_types=1);

namespace App\Livewire\Habits;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Livewire\Component;

class HabitGrid extends Component
{
    public string $currentWeekStart;

    public function mount(): void
    {
        $this->currentWeekStart = Carbon::now()
            ->startOfWeek(Carbon::MONDAY)
            ->toDateString();
    }

    public function previousWeek(): void
    {
        $this->currentWeekStart = Carbon::parse($this->currentWeekStart)
            ->subWeek()
            ->toDateString();
    }

    public function nextWeek(): void
    {
        $this->currentWeekStart = Carbon::parse($this->currentWeekStart)
            ->addWeek()
            ->toDateString();
    }

    public function goToCurrentWeek(): void
    {
        $this->currentWeekStart = Carbon::now()
            ->startOfWeek(Carbon::MONDAY)
            ->toDateString();
    }

    public function toggleHabit(int $habitId, string $date, string $currentStatus): void
    {
        $habit     = Habit::where('user_id', auth()->id())->findOrFail($habitId);
        $newStatus = $currentStatus === 'done' ? 'missed' : 'done';

        HabitLog::updateOrCreate(
            ['habit_id' => $habit->id, 'logged_date' => $date],
            [
                'status' => $newStatus,
                'count'  => $newStatus === 'done' ? $habit->target_count : 0,
            ]
        );

        if ($newStatus === 'done') {
            $habit->increment('streak_current');
            if ($habit->streak_current > $habit->streak_max) {
                $habit->update(['streak_max' => $habit->streak_current]);
            }
        } else {
            $habit->decrement('streak_current');
        }

        $this->dispatch('toast',
            message: $newStatus === 'done'
                ? $habit->title . ' validee !'
                : $habit->title . ' annulee',
            type: $newStatus === 'done' ? 'success' : 'warning'
        );
    }

    public function render()
    {
        $weekStart = Carbon::parse($this->currentWeekStart)
            ->startOfWeek(Carbon::MONDAY);

        // 7 jours de la semaine en FRANCAIS
        $joursFr   = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
        $weekDays  = collect(range(0, 6))->map(function ($i) use ($weekStart, $joursFr) {
            $date = $weekStart->copy()->addDays($i);
            return [
                'date'      => $date->toDateString(),
                'label'     => $joursFr[$i] . ' ' . $date->format('d/m'),
                'short'     => $joursFr[$i],
                'day_num'   => $date->format('d'),
                'is_today'  => $date->isToday(),
                'is_future' => $date->isFuture(),
                // Carbon MONDAY=1, TUESDAY=2... SUNDAY=0
                // Notre format frequency: [0=Dim,1=Lun,2=Mar,3=Mer,4=Jeu,5=Ven,6=Sam]
                'dow_ours'  => $date->dayOfWeek, // 0=Dim,1=Lun,...,6=Sam
            ];
        });

        $habits = Habit::where('user_id', auth()->id())
            ->where('is_active', true)
            ->get();

        // Charger tous les logs de la semaine en une requete
        $startDate = $weekStart->toDateString();
        $endDate   = $weekStart->copy()->addDays(6)->toDateString();

        $allLogs = HabitLog::whereIn('habit_id', $habits->pluck('id'))
            ->whereBetween('logged_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn ($log) => $log->habit_id . '_' . $log->logged_date);

        $weekGrid = $habits->map(function (Habit $habit) use ($weekDays, $allLogs) {
            $days = $weekDays->map(function ($day) use ($habit, $allLogs) {
                $scheduled = in_array($day['dow_ours'], (array) $habit->frequency, true);
                $key       = $habit->id . '_' . $day['date'];
                $log       = $allLogs->get($key)?->first();

                return [
                    'date'      => $day['date'],
                    'short'     => $day['short'],
                    'day_num'   => $day['day_num'],
                    'is_today'  => $day['is_today'],
                    'is_future' => $day['is_future'],
                    'scheduled' => $scheduled,
                    'status'    => $log?->status ?? ($scheduled ? 'pending' : 'off'),
                    'count'     => $log?->count ?? 0,
                ];
            });

            return [
                'habit' => $habit,
                'days'  => $days,
            ];
        });

        $isCurrentWeek = Carbon::parse($this->currentWeekStart)
            ->isSameWeek(Carbon::now());

        return view('livewire.habits.habit-grid', compact(
            'weekGrid', 'weekDays', 'isCurrentWeek'
        ));
    }
}