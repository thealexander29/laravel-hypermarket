<?php

namespace App\Http\Requests\Admin\Warehouse;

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
            'title'       => 'required|string',
            'uuid'        => 'required|string|unique:warehouses,uuid',
            'region'      => 'required|string',
            'city'        => 'required|string',
            'address'     => 'required|string',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:0,180',
            'phone'       => 'nullable|string',
            'comment'     => 'nullable|string',
            'parent_id'   => 'nullable|integer|exists:warehouses,id',
            'parent_term' => 'nullable|integer',
        ];
    }
}
