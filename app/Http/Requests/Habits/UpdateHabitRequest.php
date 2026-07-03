<?php

declare(strict_types=1);

namespace App\Http\Requests\Habits;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHabitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'        => ['sometimes', 'required', 'string', 'max:100'],
            'description'  => ['nullable', 'string'],
            'icon'         => ['nullable', 'string', 'max:50'],
            'color'        => ['nullable', 'string', 'max:30'],
            'frequency'    => ['sometimes', 'array', 'min:1'],
            'frequency.*'  => ['integer', 'between:0,6'],
            'target_count' => ['nullable', 'integer', 'min:1'],
            'unit'         => ['nullable', 'string', 'max:30'],
            'is_active'    => ['boolean'],
        ];
    }
}