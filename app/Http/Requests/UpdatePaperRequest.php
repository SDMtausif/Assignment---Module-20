<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaperRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['title' => ['sometimes','required','string','max:255'], 'authors' => ['sometimes','required','string'], 'year' => ['sometimes','required','integer','min:1000','max:'.(date('Y')+1)], 'venue' => ['sometimes','required','string','max:255'], 'doi' => ['nullable','string','max:255', Rule::unique('papers','doi')->ignore($this->route('paper'))], 'url' => ['nullable','url'], 'reading_status' => ['sometimes', Rule::in(['to_read','reading','read'])]];
    }
}
