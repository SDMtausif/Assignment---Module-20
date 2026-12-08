<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaperRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['title' => ['required','string','max:255'], 'authors' => ['required','string'], 'year' => ['required','integer','min:1000','max:'.(date('Y')+1)], 'venue' => ['required','string','max:255'], 'doi' => ['nullable','string','max:255','unique:papers,doi'], 'url' => ['nullable','url'], 'reading_status' => ['sometimes', Rule::in(['to_read','reading','read'])]];
    }
}
