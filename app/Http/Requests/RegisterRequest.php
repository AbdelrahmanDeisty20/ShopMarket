<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            "name" => [
                "required",
                "regex:/^[\p{Arabic}a-zA-Z\s]{2,}$/u",
                "max:50"
            ],
            "email" => [
                'required',
                'email'
            ],
            "password" => [
                'required',
                'confirmed',
                'min:6'
            ],
            "phone"=>[
                "required"
            ]
        ];
    }
    public function messages(): array
    {
        return [
            "name.required" => __("The name is required."),
            "phone.required" => __("The phone is required."),

            "email.required" => __("The email address is required."),
            "email.email" => __("Please enter a valid email address."),
            "password.required" => __("The password is required."),
        ];
    }
}
