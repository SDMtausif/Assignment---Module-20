<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgressLogRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['log_date' => ['required', 'date'], 'hours' => ['required', 'numeric', 'gt:0', 'max:99.99'], 'note' => ['nullable', 'string']];
    }
}
