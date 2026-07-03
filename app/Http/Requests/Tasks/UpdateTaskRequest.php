<?php

declare(strict_types=1);

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'              => ['sometimes', 'required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'category_id'        => ['nullable', 'exists:categories,id'],
            'priority'           => ['sometimes', 'in:critical,high,medium,low'],
            'type'               => ['sometimes', 'in:obligation,meeting,priority,wellness,routine'],
            'status'             => ['sometimes', 'in:pending,in_progress,completed,skipped'],
            'scheduled_date'     => ['sometimes', 'date'],
            'start_time'         => ['nullable', 'date_format:H:i'],
            'end_time'           => ['nullable', 'date_format:H:i'],
            'estimated_duration' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'actual_duration'    => ['nullable', 'integer', 'min:0'],
            'is_recurring'       => ['boolean'],
            'recurrence_rule'    => ['nullable', 'array'],
            'position'           => ['nullable', 'integer', 'min:0'],
        ];
    }
}