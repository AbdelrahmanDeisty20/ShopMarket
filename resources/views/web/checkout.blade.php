@extends('web.layouts.app')

@section('content')
<style>
    h1.page-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 2rem;
    }

    .checkout-wrap {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 20px;
        margin-top: 25px;
    }

    @media(max-width: 768px) {
        .checkout-wrap {
            grid-template-columns: 1fr;
        }
    }

    .card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }

    .checkout-summary .item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .checkout-summary .total {
        font-weight: bold;
        margin-top: 10px;
    }

    .input {
        width: 100%;
        padding: 10px 12px;
        margin: 6px 0;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .input:focus {
        outline: none;
        border-color: #4f46e5;
    }

    .text-danger {
        font-size: 12px;
        color: #dc3545;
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
    }

    .btn-gradient:hover {
        opacity: .9;
        transform: translateY(-2px);
    }

    #paymentIframeContainer iframe {
        width: 100%;
        border: none;
        border-radius: 12px;
        height: 700px;
    }
</style>

<main class="container page-center">

    <h1 class="page-title">Checkout</h1>

    <div class="checkout-wrap">

        <!-- Summary -->
        <div class="card checkout-summary">
            @if ($cart)
                @foreach ($cart->products as $product)
                    <div class="item">
                        <span>{{ $product->name_en }} x {{ $product->pivot->quantity }}</span>
                        <span>${{ number_format($product->pivot->subTotal, 2) }}</span>
                    </div>
                @endforeach

                <div class="item total">
                    <span>Total:</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
            @else
                <p>Your cart is empty.</p>
            @endif

            <div style="margin-top:20px;display:flex;gap:10px">
                <button type="button" class="btn-gradient" style="background:#6c757d">Export CSV</button>
                <button type="submit" form="checkForm" class="btn-gradient">Place Order</button>
            </div>
        </div>

        <!-- Billing & Payment -->
        <div class="card checkout-billing">
            <h3>Billing & Shipping</h3>
            <form id="checkForm">
                @csrf

                <input class="input" name="fullName" placeholder="Full name" />
                <span class="text-danger error-fullName"></span>

                <input class="input" name="email" placeholder="Email address" />
                <span class="text-danger error-email"></span>

                <input class="input" name="phone" placeholder="Phone" />
                <span class="text-danger error-phone"></span>

                <input class="input" name="address" placeholder="Address" />
                <span class="text-danger error-address"></span>

                <input class="input" name="city" placeholder="City" />
                <span class="text-danger error-city"></span>

                <input class="input" name="country" placeholder="Country" />
                <span class="text-danger error-country"></span>

                <h4 style="margin-top:15px">Payment</h4>
                <select class="input" name="payment">
                    <option value="cash">Cash on delivery</option>
                    <option value="credit">Credit / Debit Card (Paymob)</option>
                </select>
                <span class="text-danger error-payment"></span>

                <div style="margin-top:12px">
                    <small style="color:#777">
                        Note: This is a demo checkout. Press Place Order to download CSV you can import into a spreadsheet.
                    </small>
                </div>
            </form>
        </div>

    </div>

    <!-- Iframe -->
    <div id="paymentIframeContainer" style="margin-top:30px;display:none">
        <h3>Complete Payment</h3>
        <iframe id="paymobIframe"></iframe>
    </div>
</main>
@endsection

@push('js')
<script>
    $(function() {
        $("#checkForm").validate({
            rules: {
                fullName: { required: true },
                email: { required: true, email: true },
                phone: { required: true },
                country: { required: true },
                city: { required: true },
                address: { required: true },
                payment: { required: true }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                $('.error-' + element.attr("name")).html(error);
            },
            submitHandler: function(form) {
                let btn = $('button[form="checkForm"]');
                btn.prop('disabled', true).text("Processing...");

                $.ajax({
                    url: "{{ route('web.checkoutSend') }}",
                    method: "POST",
                    data: $(form).serialize(),
                    success: function(res) {
                        btn.prop('disabled', false).text("Place Order");

                        if (res.type === 'cash') {
                            Swal.fire({ icon: 'success', title: res.message, timer: 2000, showConfirmButton: false });
                            form.reset();
                        }

                        if (res.type === 'credit' && res.iframe_url) {
                            $('#paymentIframeContainer').show();
                            $('#paymobIframe').attr('src', res.iframe_url);
                            $('html, body').animate({ scrollTop: $("#paymentIframeContainer").offset().top }, 500);
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text("Place Order");
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, (k, v) => $('.error-' + k).text(v[0]));
                        } else {
                            Swal.fire('خطأ', xhr.responseJSON?.message || 'حصل خطأ غير متوقع', 'error');
                        }
                    }
                });
            }
        });
    });
</script>
@endpush
