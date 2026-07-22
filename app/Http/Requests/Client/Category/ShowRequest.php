<?php

namespace App\Http\Requests\Client\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'integer'  => 'nullable|array',
            'select'   => 'nullable|array',
            'checkbox' => 'nullable|array',
        ];
    }
}
