<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class phnoNumberRequest extends FormRequest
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
            "phone" => [
                "required",
                "regex:/^\+20(10|11|12|15)\d{8}$/", // لازم يبدأ +20 وبعدها 10 أو 11 أو 12 أو 15 ويكون 11 رقم محلي = 13 مع +20
            ]
        ];
    }

    public function messages()
    {
        return [
            "phone.required" => __("رقم الهاتف مطلوب."),
            "phone.regex" => __("رقم الهاتف يجب أن يكون مصريًا ويبدأ بـ +20 (مثال: +2010xxxxxxx)."),
        ];
    }
}
