<?php

declare(strict_types=1);

namespace App\Http\Requests\Objectives;

use Illuminate\Foundation\Http\FormRequest;

class StoreObjectiveRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'                => ['required', 'string', 'max:200'],
            'description'          => ['nullable', 'string'],
            'parent_objective_id'  => ['nullable', 'exists:objectives,id'],
            'timeframe'            => ['required', 'in:weekly,monthly,yearly'],
            'start_date'           => ['required', 'date'],
            'end_date'             => ['required', 'date', 'after:start_date'],
            'metric_type'          => ['required', 'in:manual,count,percentage'],
            'metric_target'        => ['nullable', 'numeric', 'min:0'],
        ];
    }
}