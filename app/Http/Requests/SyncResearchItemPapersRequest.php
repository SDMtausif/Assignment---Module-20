<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncResearchItemPapersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paper_ids' => ['required', 'array'],
            'paper_ids.*' => ['required', 'integer', 'distinct', 'exists:papers,id'],
        ];
    }
}
