<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user') ? $this->route('user')->id : null;

        return [
            'name'     => 'sometimes|string|max:255',
            'email'    => [
                'sometimes',
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'role'     => 'sometimes|string|in:admin,manager,agent',
            'status'   => 'sometimes|string|in:active,inactive,banned',
            'position' => 'sometimes|nullable|string|max:255',
            'phone'    => 'sometimes|string|max:20',
            'city'     => 'sometimes|string|max:255',
            'avatar'   => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gender'   => 'sometimes|string|in:male,female',
        ];
    }
}
