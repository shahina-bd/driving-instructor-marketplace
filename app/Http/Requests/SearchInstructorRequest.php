<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'postcode' => ['nullable', 'string', 'max:10'],
            'transmission' => 'nullable|in:manual,auto,automatic,both',
        ];
    }
}
