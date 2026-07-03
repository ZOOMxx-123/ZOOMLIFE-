<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OnboardingRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    private const STEPS = 3;

    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_done) {
            return redirect()->route('dashboard');
        }

        return $this->step($request, 1);
    }

    public function step(Request $request, int $step): View
    {
        $step = max(1, min($step, self::STEPS));

        $defaultCategories = [
            ['name' => 'Travail',  'icon' => 'briefcase',    'color' => '#6366f1'],
            ['name' => 'Études',   'icon' => 'academic-cap', 'color' => '#38bdf8'],
            ['name' => 'Santé',    'icon' => 'heart',         'color' => '#f43f5e'],
            ['name' => 'Sport',    'icon' => 'bolt',          'color' => '#10b981'],
            ['name' => 'Famille',  'icon' => 'home',          'color' => '#f59e0b'],
            ['name' => 'Loisirs',  'icon' => 'sparkles',      'color' => '#a78bfa'],
        ];

        return view("onboarding.step-{$step}", compact('step', 'defaultCategories'));
    }

    public function store(OnboardingRequest $request): RedirectResponse
    {
        $user = $request->user();
        $step = (int) $request->get('step', 1);

        match ($step) {
            1 => $this->saveStep1($user, $request),
            2 => $this->saveStep2($user, $request),
            3 => $this->saveStep3($user, $request),
        };

        if ($step >= self::STEPS) {
            $user->update(['onboarding_done' => true]);
            return redirect()->route('dashboard')->with('success', '🎉 Bienvenue sur ZOOMLIFE !');
        }

        return redirect()->route('onboarding.step', ['step' => $step + 1]);
    }

    private function saveStep1(object $user, Request $request): void
    {
        $user->update([
            'name'             => $request->name,
            'timezone'         => $request->timezone ?? 'Africa/Casablanca',
            'daily_goal_score' => $request->daily_goal_score ?? 15,
            'energy_level'     => $request->energy_level ?? 'medium',
        ]);
    }

    private function saveStep2(object $user, Request $request): void
    {
        foreach ($request->categories ?? [] as $cat) {
            Category::firstOrCreate(
                ['user_id' => $user->id, 'slug' => Str::slug($cat['name'])],
                array_merge($cat, ['user_id' => $user->id, 'is_system' => true])
            );
        }
    }

    private function saveStep3(object $user, Request $request): void
    {
        foreach ($request->habits ?? [] as $habit) {
            $user->habits()->create([
                'title'     => $habit['title'],
                'icon'      => $habit['icon'] ?? 'check-circle',
                'frequency' => $habit['frequency'] ?? [1, 2, 3, 4, 5],
            ]);
        }
    }
}