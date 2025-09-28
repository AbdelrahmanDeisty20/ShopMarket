@extends('web.layouts.app')

@section('content')
<main class="auth-page flex items-center justify-center min-h-[80vh]">
    <div class="auth-box bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6">{{ __('Login') }}</h2>
        <form id="loginForm">
            @csrf
            <div class="form-group mb-4">
                <label for="email" class="block text-gray-700">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <span id="error-email" class="error-text"></span>
            </div>

            <div class="form-group mb-4">
                <label for="password" class="block text-gray-700">{{ __('Password') }}</label>
                <input id="password" type="password" name="password"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <span id="error-password" class="error-text"></span>
            </div>



            <button type="submit"
                class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition">
                {{ __('Login') }}
            </button>

            <p class="switch-auth text-center mt-4 text-sm text-gray-600">
                {{ __("Don't have an account?") }}
                <a href="{{ route('web.register') }}" class="text-indigo-500 hover:underline">{{ __('Register') }}</a>
            </p>
        </form>
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('web.phone') }}"
               class="text-sm text-indigo-500 hover:underline">
               {{ __('Forgot your password?') }}
            </a>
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
    $("#loginForm").validate({
        rules: {
            email: { required: true, email: true },
            password: { required: true, minlength: 6 }
        },
        messages: {
            email: {
                required: "{{ __('البريد الإلكتروني مطلوب') }}",
                email: "{{ __('من فضلك أدخل بريد إلكتروني صالح') }}"
            },
            password: {
                required: "{{ __('هذا الحقل مطلوب') }}",
                minlength: "{{ __('كلمة المرور يجب أن تحتوي على 6 أحرف على الأقل') }}"
            }
        },
        errorElement: 'span',
        errorPlacement: function(error, element) {
            var name = element.attr('name');
            $("#error-" + name).html(error);
        },
        submitHandler: function(form) {
            $.ajax({
                url: "{{ route('web.sendLogin') }}",
                method: "POST",
                data: new FormData(form),
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '{{ __('تم تسجيل الدخول بنجاح') }}',
                        text: response.message,
                        confirmButtonText: '{{ __('حسناً') }}',
                        timer: 3000,
                        timerProgressBar: true
                }).then(() => {
                    window.location = "{{ route('web.home') }}"
                });
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        let res = xhr.responseJSON;
                            Swal.fire('❌', res.message ?? 'خطأ', 'error');
                    } 
                }
            });
        }
    });
});
</script>
@endpush
