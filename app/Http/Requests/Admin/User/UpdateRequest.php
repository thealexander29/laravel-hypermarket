<?php

namespace App\Http\Requests\Admin\User;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'user'          => 'required|array',
            'user.name'     => 'required|string|max:255',
            'user.email'    => "required|string|lowercase|email|max:255|unique:users,email,{$this->route('user')->id}",
            'user.password' => 'nullable|string|min:8|confirmed',
            'user.phone'    => 'nullable|string|max:255|regex:/^\+?[\d\s\-\(\)]{10,15}$/',
            'role_ids'      => 'nullable|array',
            'role_ids.*'    => 'required|integer|exists:roles,id',
        ];
    }

    protected function passedValidation(): UpdateRequest
    {
        $validatedData = $this->validated();
        if (empty($validatedData['user']['password'])) {
            unset($validatedData['user']['password']);
        }
        return $this->merge([
            'user'     => $validatedData['user'],
            'role_ids' => $validatedData['role_ids'] ?? [],
        ]);
    }
}
