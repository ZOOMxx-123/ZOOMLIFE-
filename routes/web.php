<?php

declare(strict_types=1);

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Auth\OnboardingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DailyLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitLogController;
use App\Http\Controllers\ObjectiveController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

// Onboarding
Route::middleware(['auth'])->prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('/',            [OnboardingController::class, 'index'])->name('index');
    Route::post('/',           [OnboardingController::class, 'store'])->name('store');
    Route::get('/step/{step}', [OnboardingController::class, 'step'])->name('step');
});

// App
Route::middleware(['auth', 'onboarding', 'timezone'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Tasks
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/',                  [TaskController::class, 'index'])->name('index');
        Route::get('/create',            [TaskController::class, 'create'])->name('create');
        Route::post('/',                 [TaskController::class, 'store'])->name('store');
        Route::post('/reorder',          [TaskController::class, 'reorder'])->name('reorder');
        Route::get('/{task}',            [TaskController::class, 'show'])->name('show');
        Route::get('/{task}/edit',       [TaskController::class, 'edit'])->name('edit');
        Route::put('/{task}',            [TaskController::class, 'update'])->name('update');
        Route::delete('/{task}',         [TaskController::class, 'destroy'])->name('destroy');
        Route::patch('/{task}/complete', [TaskController::class, 'complete'])->name('complete');
        Route::post('/{task}/duplicate', [TaskController::class, 'duplicate'])->name('duplicate');
        Route::patch('/{task}/archive',  [TaskController::class, 'archive'])->name('archive');
    });

    // Habits
    Route::prefix('habits')->name('habits.')->group(function () {
        Route::get('/',             [HabitController::class, 'index'])->name('index');
        Route::get('/create',       [HabitController::class, 'create'])->name('create');
        Route::post('/',            [HabitController::class, 'store'])->name('store');
        Route::get('/{habit}/edit', [HabitController::class, 'edit'])->name('edit');
        Route::put('/{habit}',      [HabitController::class, 'update'])->name('update');
        Route::delete('/{habit}',   [HabitController::class, 'destroy'])->name('destroy');
        Route::post('/{habit}/log',         [HabitLogController::class, 'store'])->name('log');
        Route::patch('/{habit}/log/{date}', [HabitLogController::class, 'update'])->name('log.update');
    });

    // Objectives
    Route::resource('objectives', ObjectiveController::class);

    // Daily Logs
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/',           [DailyLogController::class, 'index'])->name('index');
        Route::get('/export/csv', [DailyLogController::class, 'exportCsv'])->name('export.csv');
        Route::get('/{date}',     [DailyLogController::class, 'show'])->name('show');
        Route::post('/',          [DailyLogController::class, 'store'])->name('store');
        Route::put('/{date}',     [DailyLogController::class, 'update'])->name('update');
    });

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Analytics
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/',           [AnalyticsController::class, 'index'])->name('index');
        Route::get('/weekly',     [AnalyticsController::class, 'weekly'])->name('weekly');
        Route::get('/monthly',    [AnalyticsController::class, 'monthly'])->name('monthly');
        Route::get('/chart-data', [AnalyticsController::class, 'chartData'])->name('chart-data');
    });

    // Planning
    Route::get('/planning/{date?}', function (?string $date = null) {
        return view('planning.index', ['date' => $date ?? now()->toDateString()]);
    })->name('planning.index');

    // Journal
    Route::get('/journal', function () {
        return view('journal.index');
    })->name('journal.index');

    // Calendar
    Route::get('/calendar/{year?}/{month?}', function (?int $year = null, ?int $month = null) {
        return view('calendar.index', [
            'year'  => $year  ?? now()->year,
            'month' => $month ?? now()->month,
        ]);
    })->name('calendar.index');

    // Profile
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile.index');

    Route::patch('/profile', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'unique:users,email,' . auth()->id()],
            'timezone'         => ['nullable', 'string'],
            'theme_preference' => ['nullable', 'in:light,dark,system'],
            'daily_goal_score' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);
        auth()->user()->update(
            $request->only(['name', 'email', 'timezone', 'theme_preference', 'daily_goal_score'])
        );
        return back()->with('success', 'Profil mis a jour !');
    })->name('profile.update');
});