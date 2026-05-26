<?php

namespace App\Http\Requests\Admin\Product;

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
            'product.title'            => 'required|string|max:255',
            'product.article'          => 'required|string|max:255|unique:products,article',
            'product.description'      => 'required|string',
            'product.content'          => 'required|string',
            'product.price'            => 'required|numeric',
            'product.old_price'        => 'required|numeric',
            'product.quantity'         => 'required|numeric',
            'product.category_id'      => 'required|integer|exists:categories,id',
            'product.product_group_id' => 'required|integer|exists:product_groups,id',
            'images'                   => 'nullable|array',
            'images.*'                 => 'required|file',
            'images_clear'             => 'nullable|array',
            'images_clear.*'           => 'required|integer|exists:images,id',
            'parameters'               => 'nullable|array',
            'parameters.*.id'          => 'required|integer|exists:parameters,id',
            'parameters.*.value'       => 'required|string',
        ];
    }

    protected function passedValidation(): UpdateRequest
    {
        $validatedData = $this->validated();
        return $this->merge([
            'product'      => $validatedData['product'],
            'images'       => $this->images ?? [],
            'images_clear' => $this->images_clear ?? [],
            'parameters'   => $validatedData['parameters'],
        ]);
    }
}
