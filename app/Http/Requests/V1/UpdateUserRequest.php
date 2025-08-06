<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->route('user');
        
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId, '_id'),
            ],
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'phone' => 'sometimes|nullable|string|max:20',
            'role' => 'sometimes|nullable|string|in:admin,user,manager',
            'status' => 'sometimes|nullable|string|in:active,inactive,pending',
            'profile_image' => 'sometimes|nullable|string|url',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            'role.in' => 'The role must be one of: admin, user, manager.',
            'status.in' => 'The status must be one of: active, inactive, pending.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'name',
            'email' => 'email address',
            'password' => 'password',
            'phone' => 'phone number',
            'role' => 'user role',
            'status' => 'user status',
            'profile_image' => 'profile image',
        ];
    }
} 