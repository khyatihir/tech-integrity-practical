<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->user()->can('task.edit')) {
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
                'due_date' => ['nullable', 'date'],
            ];
        }

        return [
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_progress',
                    'completed'
                ])
            ],
        ];
    }
}
