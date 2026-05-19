<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_progress',
                    'completed'
                ])
            ],
            'assigned_to' => ['required', 'exists:users,id'],
            'parent_id' => ['nullable', 'exists:tasks,id'],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
