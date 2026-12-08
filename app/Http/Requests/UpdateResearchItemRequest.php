<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateResearchItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['title' => ['sometimes', 'required', 'string', 'max:255'], 'description' => ['nullable', 'string'], 'type' => ['sometimes', Rule::in(['reading','experiment','writing'])], 'status' => ['sometimes', Rule::in(['planned','in_progress','blocked','done'])], 'priority' => ['sometimes', Rule::in(['low','medium','high'])], 'due_date' => ['nullable', 'date', 'after_or_equal:today'], 'blocked_reason' => ['nullable', 'string']];
    }
}
