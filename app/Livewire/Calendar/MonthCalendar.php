<?php

declare(strict_types=1);

namespace App\Livewire\Calendar;

use App\Models\DailyLog;
use App\Models\Task;
use Carbon\Carbon;
use Livewire\Component;

class MonthCalendar extends Component
{
    public int     $year;
    public int     $month;
    public ?string $selectedDate = null;

    public function mount(?int $year = null, ?int $month = null): void
    {
        $this->year  = $year  ?? now()->year;
        $this->month = $month ?? now()->month;
    }

    public function previousMonth(): void
    {
        $dt          = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->year  = $dt->year;
        $this->month = $dt->month;
        $this->selectedDate = null;
    }

    public function nextMonth(): void
    {
        $dt          = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->year  = $dt->year;
        $this->month = $dt->month;
        $this->selectedDate = null;
    }

    public function goToCurrentMonth(): void
    {
        $this->year  = now()->year;
        $this->month = now()->month;
        $this->selectedDate = null;
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = ($this->selectedDate === $date) ? null : $date;
    }

    public function render()
    {
        $start = Carbon::create($this->year, $this->month, 1)->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $logs = DailyLog::where('user_id', auth()->id())
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($log) => $log->date->toDateString());

        $weeks   = [];
        $current = $start->copy()->startOfWeek(Carbon::MONDAY);

        while ($current->lte($end->copy()->endOfWeek(Carbon::MONDAY))) {
            $week = [];
            for ($d = 0; $d < 7; $d++) {
                $date    = $current->copy()->addDays($d);
                $dateStr = $date->toDateString();
                $log     = $logs[$dateStr] ?? null;

                $taskCount = Task::where('user_id', auth()->id())
                    ->where('scheduled_date', $dateStr)
                    ->count();

                $week[] = [
                    'date'           => $dateStr,
                    'day'            => $date->day,
                    'isCurrentMonth' => $date->month === $this->month,
                    'isToday'        => $dateStr === now()->toDateString(),
                    'score'          => $log?->final_score,
                    'mood'           => $log?->mood,
                    'hasLog'         => $log !== null,
                    'tasks_total'    => $log?->tasks_total ?? $taskCount,
                    'tasks_done'     => $log?->tasks_completed ?? 0,
                ];
            }
            $weeks[]  = $week;
            $current->addWeek();
        }

        $selectedTasks = null;
        if ($this->selectedDate) {
            $selectedTasks = Task::where('user_id', auth()->id())
                ->with('category')
                ->where('scheduled_date', $this->selectedDate)
                ->orderBy('position')
                ->orderBy('start_time')
                ->get();
        }

        $isCurrentMonth = ($this->year === now()->year && $this->month === now()->month);

        return view('livewire.calendar.month-calendar', compact(
            'weeks', 'start', 'selectedTasks', 'isCurrentMonth'
        ));
    }
}