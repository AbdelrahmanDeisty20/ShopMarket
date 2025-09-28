@extends('web.layouts.app')

@section('content')
    <main class="auth-page flex items-center justify-center min-h-[80vh]">
        <div class="auth-box bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-center mb-6">{{ __('Forget password') }}</h2>

            <form id="phoneForm">
                @csrf
                <div class="form-group mb-4">
                    <label for="code" class="block text-gray-700">{{ __('Enter your phone number') }}</label>
                    <input id="code" type="text" name="phone"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="{{ __('phone') }}">
                    <span id="error-phone" class="error-text"></span>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition">
                    {{ __('sent') }}
                </button>
            </form>
        </div>
    </main>
@endsection

@push('js')
    <style>
        .error-text {
            color: #dc3545;
            font-size: 14px;
        }
    </style>
    <script>
        $(document).ready(function() {
            $.validator.addMethod("phone_egypt", function(value, element) {
                // لازم يبدأ +20 وبعدها 010 أو 011 أو 012 أو 015
                const egyptRegex = /^\+20(10|11|12|15)\d{8}$/;
                return this.optional(element) || egyptRegex.test(value);
            }, "{{ __('رقم الهاتف يجب أن يكون مصريًا ويبدأ بـ +20 (مثال: +2010xxxxxxx).') }}");

            $("#phoneForm").validate({
                rules: {
                    phone: {
                        required: true,
                        phone_egypt: true,
                    }
                },
                messages: {
                    phone: {
                        required: "{{ __('هذا الحقل مطلوب') }}",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    var name = element.attr('name');
                    $("#error-" + name).html(error);
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: "{{ route('web.Sendphone') }}",
                        data: new FormData(form),
                        method: "POST",
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __('تم الإرسال') }}',
                                text: response.message,
                                confirmButtonText: '{{ __('تحقق من رقم هاتفك') }}',
                                timer: 4000,
                                timerProgressBar: true
                            }).then(() => {
                                window.location = "{{ route('web.changePassword') }}"
                            });

                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let res = xhr.responseJSON;
                            Swal.fire('❌', res.message ?? 'خطأ', 'error');
                            }
                        }
                    })
                }

            });


        });
    </script>
@endpush
