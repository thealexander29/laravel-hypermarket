<?php

namespace App\Http\Requests\Admin\Parameter;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'        => 'required|string',
            'label'        => 'nullable|string',
            'filter_type'  => 'required|integer|in:' . ParameterFilterTypeEnum::valuesAsString(),
            'is_show_card' => 'nullable|boolean',
        ];
    }
}
