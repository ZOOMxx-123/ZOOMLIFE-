<?php

declare(strict_types=1);

namespace App\Http\Requests\DailyLogs;

use Illuminate\Foundation\Http\FormRequest;

class StoreDailyLogRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'date'               => ['required', 'date'],
            'manual_score'       => ['nullable', 'numeric', 'min:0', 'max:20'],
            'mood'               => ['nullable', 'in:excellent,good,neutral,difficult,terrible'],
            'energy_morning'     => ['nullable', 'in:low,medium,high'],
            'journal_positive'   => ['nullable', 'string', 'max:2000'],
            'journal_improvement'=> ['nullable', 'string', 'max:2000'],
            'journal_feeling'    => ['nullable', 'string', 'max:2000'],
        ];
    }
}