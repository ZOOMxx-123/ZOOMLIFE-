<?php

declare(strict_types=1);

namespace App\Livewire\Journal;

use App\Models\DailyLog;
use Carbon\Carbon;
use Livewire\Component;

class DailyJournal extends Component
{
    public string  $date                = '';
    public ?string $journal_positive    = null;
    public ?string $journal_improvement = null;
    public ?string $journal_feeling     = null;
    public ?string $mood                = null;
    public string  $manual_score        = '';
    public bool    $saved               = false;

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->loadLog();
    }

    public function loadLog(): void
    {
        $this->journal_positive    = null;
        $this->journal_improvement = null;
        $this->journal_feeling     = null;
        $this->mood                = null;
        $this->manual_score        = '';
        $this->saved               = false;

        $log = DailyLog::where('user_id', auth()->id())
            ->where('date', $this->date)
            ->first();

        if ($log) {
            $this->journal_positive    = $log->journal_positive;
            $this->journal_improvement = $log->journal_improvement;
            $this->journal_feeling     = $log->journal_feeling;
            $this->mood                = $log->mood;
            $this->manual_score        = $log->manual_score !== null
                ? (string) $log->manual_score
                : '';
        }
    }

    public function updatedDate(): void
    {
        $this->loadLog();
    }

    public function previousDay(): void
    {
        $this->date = Carbon::parse($this->date)->subDay()->toDateString();
        $this->loadLog();
    }

    public function nextDay(): void
    {
        $next = Carbon::parse($this->date)->addDay();
        if ($next->lte(now())) {
            $this->date = $next->toDateString();
            $this->loadLog();
        }
    }

    public function goToToday(): void
    {
        $this->date = now()->toDateString();
        $this->loadLog();
    }

    public function save(): void
    {
        $this->validate([
            'date'                => ['required', 'date'],
            'mood'                => ['nullable', 'in:excellent,good,neutral,difficult,terrible'],
            'manual_score'        => ['nullable', 'numeric', 'min:0', 'max:20'],
            'journal_positive'    => ['nullable', 'string', 'max:2000'],
            'journal_improvement' => ['nullable', 'string', 'max:2000'],
            'journal_feeling'     => ['nullable', 'string', 'max:2000'],
        ]);

        DailyLog::updateOrCreate(
            ['user_id' => auth()->id(), 'date' => $this->date],
            [
                'journal_positive'    => $this->journal_positive,
                'journal_improvement' => $this->journal_improvement,
                'journal_feeling'     => $this->journal_feeling,
                'mood'                => $this->mood ?: null,
                'manual_score'        => $this->manual_score !== '' ? (float) $this->manual_score : null,
            ]
        );

        $this->saved = true;
        $this->dispatch('toast', message: 'Bilan enregistre !', type: 'success');
    }

    public function render()
    {
        $recentLogs = DailyLog::where('user_id', auth()->id())
            ->orderByDesc('date')
            ->limit(20)
            ->get();

        $isToday = $this->date === now()->toDateString();

        return view('livewire.journal.daily-journal', compact('recentLogs', 'isToday'));
    }
}