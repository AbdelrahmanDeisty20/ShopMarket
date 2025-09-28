@extends('web.layouts.app')

@section('content')
<style>
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
        align-items: start;
    }

    @media(max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }

    h1.page-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 2rem;
    }

    .side-panel, .form-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .side-panel:hover, .form-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }

    .side-panel h4 {
        font-weight: bold;
        margin-bottom: 10px;
        color: #4f46e5;
    }

    .side-panel p {
        color: #777;
        margin-bottom: 15px;
    }

    .input {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        color: #333;
    }

    .btn-gradient {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: bold;
        text-transform: uppercase;
        text-align: center;
        color: #fff;
        background: linear-gradient(135deg, #4f46e5, #6d28d9);
        border: none;
        cursor: pointer;
        transition: all .3s ease;
        width: 100%;
        margin-top: 10px;
    }

    .btn-gradient:hover {
        opacity: .9;
        transform: translateY(-2px);
    }

    .error-text {
        color: #dc3545;
        font-size: 14px;
        display: block;
        margin-top: 4px;
        margin-bottom: 6px;
    }

    .contact-us-map #map {
        width: 100%;
        height: 260px;
        border-radius: 12px;
        border: 1px solid #eee;
    }
</style>

<main class="container page-center">

    <h1 class="page-title">{{__("Contact Us")}}</h1>

    <div class="contact-grid">

        <!-- Side Panel: Address + Map -->
        <div class="side-panel">
            <h4>{{__("العنوان")}}</h4>
            <p>{{ $setting->address }}</p>

            <div class="contact-us-map">
                <div id="map" data-address="{{ $setting->address }}"></div>
                <input type="hidden" name="lat" value="{{ $setting->location['lat'] }}">
                <input type="hidden" name="lng" value="{{ $setting->location['lng'] }}">
            </div>

        </div>

        <!-- Contact Form -->
        <div class="form-card">
            <form id="contactForm">
                @csrf
                <input class="input" id="cname" name="name" placeholder="{{__('Your Name')}}" />
                <span class="error-text error-name"></span>

                <input class="input" id="cemail" name="email" placeholder="{{__('Your Email')}}" />
                <span class="error-text error-email"></span>

                <textarea class="input" id="cmsg" name="message" placeholder="{{__('Message')}}" rows="6"></textarea>
                <span class="error-text error-message"></span>

                <input class="btn-gradient" type="submit" value="{{__("Send Message")}}">
            </form>
        </div>

    </div>

</main>
@endsection

@push('js')
{{-- خرائط جوجل --}}
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBdarVlRZOccFIGWJiJ2cFY8-Sr26ibiyY&libraries=places&callback=initAutocomplete&language={{ app()->getLocale() }}" async></script>
<script src="{{ asset('web/js/map.js') }}"></script>

<script>
    $(document).ready(function() {
        $.validator.addMethod("validName", function(value, element) {
            return this.optional(element) || /^[\u0600-\u06FFa-zA-Z\s]+$/.test(value);
        }, "لا تسمح بالحروف الخاصة أو الأرقام");

        $("#contactForm").validate({
            rules: {
                name: { required: true, validName: true, minlength: 2, maxlength: 50 },
                email: { required: true, email: true },
                message: { required: true, minlength: 3, maxlength: 255 }
            },
            messages: {
                name: { required: "{{ __('الاسم مطلوب') }}", minlength: "{{ __('الاسم يجب أن يحتوي على الأقل على حرفين') }}", maxlength: "{{ __('الاسم يجب ألا يتجاوز 50 حرفاً') }}" },
                email: { required: "{{ __('البريد الإلكتروني مطلوب') }}", email: "{{ __('من فضلك أدخل بريد إلكتروني صالح') }}" },
                message: { required: "{{ __('الرسالة مطلوبة') }}", minlength: "{{ __('الرسالة يجب أن تحتوي على 3 أحرف على الأقل') }}", maxlength: "{{ __('الرسالة يجب ألا تتجاوز 255 حرفاً') }}" }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                var name = element.attr('name');
                $(".error-" + name).html(error);
            },
            submitHandler: function(form) {
                $('input[type="submit"]').prop('disabled', true);
                $('input[type="submit"]').after(`<div class="spinner-border text-primary" role="status" id="loadingSpinner" style="margin-left:10px;"><span class="visually-hidden">Loading...</span></div>`);

                $.ajax({
                    url: "{{ route('web.sendContact') }}",
                    method: "POST",
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        $('#loadingSpinner').remove();
                        $('input[type="submit"]').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('تم الإرسال بنجاح') }}',
                            text: response.message,
                            confirmButtonText: '{{ __('حسناً') }}',
                            timer: 3000,
                            timerProgressBar: true
                        });
                        form.reset();
                    },
                    error: function(xhr) {
                        $('#loadingSpinner').remove();
                        $('input[type="submit"]').prop('disabled', false);
                        if (xhr.status === 422) {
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
