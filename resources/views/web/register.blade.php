@extends('web.layouts.app')

@section('content')
<main class="auth-page flex items-center justify-center min-h-[80vh]">
    <div class="auth-box bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6">{{ __('Register') }}</h2>
        <form id="registerForm">
            @csrf
            <div class="form-group mb-4">
                <label for="name" class="block text-gray-700">{{ __('Name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <span id="error-name" class="error-text"></span>
            </div>

            <div class="form-group mb-4">
                <label for="email" class="block text-gray-700">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <span id="error-email" class="error-text"></span>
            </div>
            <div class="form-group mb-4">
                <label for="phone" class="block text-gray-700">{{ __('phone') }}</label>
                <input id="phone" type="text" name="phone"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <span id="error-phone" class="error-text"></span>
            </div>

            <div class="form-group mb-4">
                <label for="password" class="block text-gray-700">{{ __('Password') }}</label>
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
                {{ __('Register') }}
            </button>

            <p class="switch-auth text-center mt-4 text-sm text-gray-600">
                {{ __('Already have an account?') }}
                <a href="{{ route('web.login') }}" class="text-indigo-500 hover:underline">{{ __('Login') }}</a>
            </p>
        </form>
    </div>
</main>
@endsection

@push('js')
<script>
$(document).ready(function() {
    $("#registerForm").validate({
        rules: {
            name: { required: true, minlength: 2, maxlength: 50 },
            email: { required: true, email: true },
            password: { required: true, minlength: 6 },
            phone:{required:true},
            password_confirmation: { required: true, equalTo: "#password" }
        },
        messages: {
            name: {
                required: "{{ __('الاسم مطلوب') }}",
                minlength: "{{ __('الاسم يجب أن يحتوي على الأقل على حرفين') }}",
                maxlength: "{{ __('الاسم يجب ألا يتجاوز 50 حرفاً') }}"
            },
            email: {
                required: "{{ __('البريد الإلكتروني مطلوب') }}",
                email: "{{ __('من فضلك أدخل بريد إلكتروني صالح') }}"
            },
            password: {
                required: "{{ __('هذا الحقل مطلوب') }}",
                minlength: "{{ __('كلمة المرور يجب أن تحتوي على 6 أحرف على الأقل') }}"
            },
            phone:{
                required: "{{ __('هذا الحقل مطلوب') }}"

            },
            password_confirmation: {
                required: "{{ __('هذا الحقل مطلوب') }}",
                equalTo: "{{ __('كلمة المرور غير متطابقة') }}"
            }
        },
        errorElement: "span",
        errorPlacement: function(error, element) {
            var id = element.attr('name');
            $('#error-' + id).html(error);
        },
        submitHandler: function(form) {
            $.ajax({
                url: "{{ route('web.sendRegister') }}",
                type: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '{{ __('تم التسجيل بنجاح') }}',
                        text: response.message,
                        confirmButtonText: '{{ __('حسناً') }}',
                        timer: 3000,
                        timerProgressBar: true
                    });
                    form.reset();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $('#error-' + key).text(value[0]);
                        });
                    } else {
                        alert('حدث خطأ، الرجاء المحاولة لاحقاً');
                    }
                }
            });
        }
    });
});
</script>
@endpush
