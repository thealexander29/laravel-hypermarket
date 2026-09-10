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
            'integer'        => 'nullable|array',
            'integer.from.*' => 'required|integer',
            'integer.to.*'   => 'required|integer',
            'select'         => 'nullable|array',
            'select.*'       => 'required|string',
            'checkbox'       => 'nullable|array',
            'checkbox.*'     => 'required|array',
            'checkbox.*.*'   => 'required|string',
        ];
    }
}
