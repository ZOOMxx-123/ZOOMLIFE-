<?php

declare(strict_types=1);

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'category_id'        => ['nullable', 'exists:categories,id'],
            'parent_task_id'     => ['nullable', 'exists:tasks,id'],
            'priority'           => ['required', 'in:critical,high,medium,low'],
            'type'               => ['required', 'in:obligation,meeting,priority,wellness,routine'],
            'scheduled_date'     => ['required', 'date'],
            'start_time'         => ['nullable', 'date_format:H:i'],
            'end_time'           => ['nullable', 'date_format:H:i', 'after:start_time'],
            'estimated_duration' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'is_recurring'       => ['boolean'],
            'recurrence_rule'    => ['nullable', 'array'],
        ];
    }
}