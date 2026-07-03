<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'step'               => ['required', 'integer', 'between:1,3'],
            'name'               => ['sometimes', 'required', 'string', 'max:100'],
            'timezone'           => ['nullable', 'string', 'timezone'],
            'daily_goal_score'   => ['nullable', 'integer', 'min:1', 'max:20'],
            'energy_level'       => ['nullable', 'in:low,medium,high'],
            'categories'         => ['nullable', 'array'],
            'categories.*.name'  => ['required_with:categories', 'string'],
            'categories.*.icon'  => ['nullable', 'string'],
            'categories.*.color' => ['nullable', 'string'],
            'habits'             => ['nullable', 'array'],
            'habits.*.title'     => ['required_with:habits', 'string'],
            'habits.*.frequency' => ['nullable', 'array'],
        ];
    }
}