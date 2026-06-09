<?php

namespace App\Http\Requests\Admin\Product;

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
            'product.title'            => 'required|string|max:255',
            'product.article'          => 'required|integer|max:255|unique:products,article',
            'product.description'      => 'required|string',
            'product.content'          => 'required|string',
            'product.price'            => 'required|numeric',
            'product.old_price'        => 'nullable|numeric',
            'product.quantity'         => 'required|numeric',
            'product.category_id'      => 'required|integer|exists:categories,id',
            'product.product_group_id' => 'required|integer|exists:product_groups,id',
            'product.parent_id'        => 'nullable|integer|exists:products,id',
            'images'                   => 'nullable|array',
            'images.*'                 => 'required|file',
            'parameters'               => 'nullable|array',
            'parameters.*.id'          => 'required|integer|exists:parameters,id',
            'parameters.*.value'       => 'required|string',
        ];
    }

    protected function passedValidation(): StoreRequest
    {
        $validatedData = $this->validated();
        return $this->merge([
            'product'    => $validatedData['product'],
            'images'     => $validatedData['images'] ?? [],
            'parameters' => $validatedData['parameters'] ?? [],
        ]);
    }
}
