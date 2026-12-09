<?php

namespace App\Http\Requests\Admin\User;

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
            'user'          => 'required|array',
            'user.name'     => 'required|string|max:255',
            'user.email'    => 'required|string|max:255|lowercase|email|unique:users,email',
            'user.password' => 'required|string|min:8|confirmed',
            'user.phone'    => 'nullable|string|max:255|regex:/^\+?[\d\s\-\(\)]{10,15}$/',
            'role_ids'      => 'nullable|array',
            'role_ids.*'    => 'required|integer|exists:roles,id',
        ];
    }

    protected function passedValidation(): StoreRequest
    {
        $validatedData = $this->validated();
        return $this->merge([
            'user'     => $validatedData['user'],
            'role_ids' => $validatedData['role_ids'] ?? [],
        ]);
    }
}
