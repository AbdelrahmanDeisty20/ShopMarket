<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            "fullName" => [
                "required",
            ],
            "email" => [
                'required',
                'email'
            ],
            "phone" => [
                "required"
            ],
            "address" => [
                'required'
            ],
            "city" => [
                'required'
            ],
            "payment"  => [
                "required",
                "in:cash,credit,كاش,بطاقة"
            ],
            "country"=>[
                'required'
            ]
        ];
    }
    public function messages(): array
    {
        return [
            "fullName.required" => __("من فضلك أدخل اسمك الكامل."),
            "country.required" => __("من فضلك أدخل الدولة."),
            "email.required"    =>__( "البريد الإلكتروني مطلوب."),
            "email.email"       =>__( "البريد الإلكتروني غير صحيح."),
            "phone.required"    => __("رقم الهاتف مطلوب."),
            "address.required"  => __("العنوان مطلوب."),
            "city.required"     => __("المدينة مطلوبة."),
            "payment.required"  => __("يرجى اختيار وسيلة الدفع."),
            "payment.in"        => __("وسيلة الدفع يجب أن تكون كاش أو بطاقة ائتمانية."),
        ];
    }
}
