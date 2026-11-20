<?php

namespace App\Http\Requests\Client\Order;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CalculateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'shipping_method_id' => 'nullable|integer|exists:shipping_methods,id',
            'shipping_uuid'      => 'nullable|string',
            'payment_method_id'  => 'nullable|integer|exists:payment_methods,id',
        ];
    }
}
