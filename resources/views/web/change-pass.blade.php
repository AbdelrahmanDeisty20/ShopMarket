@extends('web.layouts.app')

@section('content')
    <main class="auth-page flex items-center justify-center min-h-[80vh]">
        <div class="auth-box bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-center mb-6">{{ __('Reset Password') }}</h2>

            {{-- Step 1: إدخال الكود --}}
            <div id="verify-step">
                <form id="verifyCodeForm">
                    @csrf
                    <div class="form-group mb-4">
                        <label for="code" class="block text-gray-700">{{ __('Enter Verification Code') }}</label>
                        <input id="code" type="text" name="code"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <span id="error-code" class="error-text"></span>
                    </div>
                    <button type="submit"
                        class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition">
                        {{ __('Verify Code') }}
                    </button>
                </form>
            </div>

            {{-- Step 2: تغيير كلمة المرور --}}
            <div id="reset-step" style="display:none;">
                <form id="resetPasswordForm">
                    @csrf
                    <input type="hidden" name="phone" id="reset-phone"> {{-- نخزن رقم الهاتف هنا --}}

                    <div class="form-group mb-4">
                        <label for="password" class="block text-gray-700">{{ __('New Password') }}</label>
                        <input id="password" type="password" name="password"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <span id="error-password" class="error-text"></span>
                    </div>

                    <div class="form-group mb-4">
                        <label for="password_confirmation" class="block text-gray-700">{{ __('Confirm Password') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <span id="error-password_confirmation" class="error-text"></span>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition">
                        {{ __('Reset Password') }}
                    </button>
                </form>
            </div>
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
            // ✅ تحقق من الكود
            $("#verifyCodeForm").validate({
                rules: {
                    code: { required: true }
                },
                messages: {
                    code: '{{ __('هذا الحقل مطلوب') }}',
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    var name = element.attr('name');
                    $('#error-' + name).html(error);
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: "{{ route('web.sendCode') }}",
                        method: "POST",
                        data: new FormData(form),
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire('✔', response.message, 'success').then(() => {
                                $("#verify-step").hide();
                                $("#reset-phone").val(response.phone); // خزن الهاتف
                                $("#reset-step").fadeIn();
                            });
                        },
                        error: function(xhr) {
                            let res = xhr.responseJSON;
                            Swal.fire('❌', res.message ?? 'خطأ', 'error');
                        }
                    });
                }
            });

            // ✅ إعادة تعيين كلمة المرور
            $("#resetPasswordForm").validate({
                rules: {
                    password: { required: true, minlength: 6 },
                    password_confirmation: { required: true, equalTo: "#password" }
                },
                messages: {
                    password: {
                        required: '{{ __("هذا الحقل مطلوب") }}',
                        minlength: '{{ __("كلمة المرور يجب ألا تقل عن 6 أحرف") }}'
                    },
                    password_confirmation: {
                        required: '{{ __("هذا الحقل مطلوب") }}',
                        equalTo: '{{ __("كلمة المرور غير متطابقة") }}'
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    var name = element.attr('name');
                    $('#error-' + name).html(error);
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: "{{ route('web.resetPassword') }}",
                        method: "POST",
                        data: new FormData(form),
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            Swal.fire('✔', res.message, 'success').then(() => {
                                window.location.href = "{{ route('web.login') }}";
                            });
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            for (const key in errors) {
                                $('#error-' + key).text(errors[key][0]);
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush