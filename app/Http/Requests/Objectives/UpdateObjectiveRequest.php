<?php

declare(strict_types=1);

namespace App\Http\Requests\Objectives;

use Illuminate\Foundation\Http\FormRequest;

class UpdateObjectiveRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'               => ['sometimes', 'required', 'string', 'max:200'],
            'description'         => ['nullable', 'string'],
            'progress_percentage' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'status'              => ['sometimes', 'in:active,achieved,failed,paused'],
            'metric_current'      => ['nullable', 'numeric', 'min:0'],
            'end_date'            => ['sometimes', 'date'],
        ];
    }
}