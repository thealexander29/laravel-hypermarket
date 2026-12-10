<?php

namespace App\Http\Requests\Client\Order;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'shipping_method_id' => 'required|integer|exists:shipping_methods,id',
            'shipping_uuid'      => 'required|string',
            'payment_method_id'  => 'required|integer|exists:payment_methods,id',
            'contact'            => 'required|array',
            'contact.name'       => 'required|string|max:255',
            'contact.email'      => 'required|string|max:255|lowercase|email',
            'contact.phone'      => 'required|string|max:255|regex:/^\+?[\d\s\-\(\)]{10,15}$/',
        ];
    }
}
