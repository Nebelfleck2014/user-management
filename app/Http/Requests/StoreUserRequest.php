<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|string|in:admin,manager,agent',
            'status'   => 'required|string|in:active,inactive,banned',
            'position' => 'nullable|string|max:255',
            'phone'    => 'required|string|max:20',
            'city'     => 'required|string|max:255',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gender'   => 'required|string|in:male,female',
        ];
    }
}
