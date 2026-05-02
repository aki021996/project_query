<?php

namespace App\Http\Requests;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'username'  => 'required|string|max:255',
        'useremail' => 'required|email',
        'userage'   => 'required|integer|min:18|max:21',
        'usercity'  => 'required',

        // 🔐 Password rules
        'userpass'  => 'required|alpha_num|min:6',
        ];
        return $req->all();
    }

    public function messages(): array
{
    return [
        // Name
        'username.required' => 'Name is required',
        'username.string'   => 'Name must be valid text',
        'username.max'      => 'Name must not exceed 50 characters',

        // Email
        'useremail.required' => 'Email is required',
        'useremail.email'    => 'Please enter a valid email address',

        // Age
        'userage.required' => 'Age is required',
        'userage.integer'  => 'Age must be a number',
        'userage.min'      => 'Minimum age is 18',
        'userage.max'      => 'Maximum age is 21',

        // City
        'usercity.required' => 'Please select a city',

        // Password
        'userpass.required'  => 'Password is required',
        'userpass.alpha_num' => 'Password must contain only letters and numbers',
        'userpass.min'       => 'Password must be at least 6 characters long',
    ];
}
}
