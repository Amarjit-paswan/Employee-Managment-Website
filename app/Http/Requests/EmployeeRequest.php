<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
             //validate the input fields
            'name' => 'required|string|max:30',
            'email' => 'required|email|unique:employees,email,' . $this->employee,
            'phone' => 'required|digits:10',
            'department_id' => 'required|exists:departments,id',
            'designation' => 'required|string|max:50',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'profile_photo' => $this->isMethod('post')
                            ? 'required|image|mimes:jpeg,jpg,png'
                            : 'nullable|image|mimes:jpeg,jpg,png',
     
        ];
    }

     public function messages(): array
    {
        return [

            'name.required' => 'Name is required',

            'email.required' => 'Email is required',
            'email.email' => 'Email format is invalid',
            'email.unique' => 'Email already exists',

            'phone.required' => 'Phone is required',
            'phone.digits' => 'Phone must be 10 digits',

            'department_id.required' => 'Department is required',
            'department_id.exists' => 'Selected department is invalid',

            'designation.required' => 'Designation is required',

            'salary.required' => 'Salary is required',
            'salary.numeric' => 'Salary must be numeric',

            'joining_date.required' => 'Joining date is required',
            'joining_date.date' => 'Joining date must be valid',

            'status.required' => 'Status is required',
            'status.in' => 'Status must be active or inactive',

            'profile_photo.required' => 'Profile photo is required',
            'profile_photo.image' => 'Profile photo must be an image',
            'profile_photo.mimes' => 'Profile photo must be jpeg, jpg or png',
        ];
    }
}
