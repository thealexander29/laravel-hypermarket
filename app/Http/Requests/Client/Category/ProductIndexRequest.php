<?php

namespace App\Http\Requests\Client\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filters'          => 'nullable|array',
            'filters.integer'  => 'nullable|array',
            'filters.select'   => 'nullable|array',
            'filters.checkbox' => 'nullable|array',
        ];
    }
}
