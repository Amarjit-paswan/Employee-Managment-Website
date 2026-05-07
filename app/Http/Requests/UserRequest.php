<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:4',
            'confirm_password' => 'required|same:password',
            'role' => 'required'
        ];
    }

    public function messages(): array
    {
        return [

            'name.required' => 'Name is required',

            'email.required' => 'Email is required',
            'email.email' => 'Email format is invalid',

            'password.required' => 'Password is required',
            'confirm_password.required' => 'Confirm Password is required',

            'password.min' => 'Password must be at least 4 characters',

            'confirm_password.same' => 'Password confirmation does not match',

            'role.required' => 'Role is required'
        ];
    }
}
