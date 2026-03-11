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
            'username'  => 'required|string|min:3|max:50',
            'useremail' => 'required|email|unique:users,email',
            'userage'   => 'required|integer|min:18|max:60',
            'usercity'  => 'required|string|min:2|max:50',
        ];
    }

     public function messages(): array
    {
        return [
            'username.required'  => 'Please enter a Name.',
            'username.min'       => 'The Name must be at least :min characters.',
            'useremail.required' => 'Please enter an Email address.',
            'useremail.email'    => 'Please enter a valid Email address.',
            'useremail.unique'   => 'This Email is already registered.',
            'userage.required'   => 'Please enter the user’s Age.',
            'userage.integer'    => 'Agegrpup must be a number.',
            'usercity.required'  => 'Please enter a City.',
        ];
    }

    /**
     * Custom attribute names for error messages.
     */
    /* public function attributes(): array
    {
        return [
            'username'  => 'Name',
            'useremail' => 'Email',
            'userage'   => 'Age',
            'usercity'  => 'City',
        ];
    } */
}

