@extends('web.layouts.app')

@section('content')
<style>
    /* البطاقة الرئيسية */
    .cart-wrapper {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-top: 25px;
        align-items: start;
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

    h1.page-title, h3 {
        text-align: center;
        color: #333;
        margin-bottom: 1rem;
    }

    /* Cart Item */
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item h3 {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
        color: #4f46e5;
    }

    .cart-item small {
        color: #777;
    }

    .cart-item input.qty-input {
        width: 60px;
        padding: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
        text-align: center;
    }

    .item-total {
        font-weight: bold;
        color: #10b981;
        margin-bottom: 6px;
    }

    .remove-item {
        color: #ff6b6b;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }

    /* Summary */
    .summary h3 {
        margin-bottom: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        color: #333;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        font-weight: bold;
        margin-bottom: 20px;
        font-size: 18px;
        color: #10b981;
    }

    .btn-gradient {
        /* display: inline-block; */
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
    }

    .btn-gradient:hover {
        opacity: .9;
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cart-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="container page-center">

    <h1 class="page-title">🛒 {{__("Your Cart")}}</h1>

    <div class="cart-wrapper">

        <!-- Cart Items -->
        <div class="card">
            @forelse($cartProducts as $product)
                <div class="cart-item" data-id="{{ $product->id }}">
                    <div>
                        <h3>{{ $product->name }}</h3>
                        <small>{{__("Product")}} #{{ $product->id }}</small>
                    </div>

                    <div style="text-align:right">
                        <div style="margin-bottom:6px">
                            <input type="number" value="{{ $product->pivot->quantity }}" min="1" class="qty-input">
                            <span style="margin-left:6px;color:#777;">x ${{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="item-total">
                            ${{ number_format($product->pivot->quantity * $product->price, 2) }}
                        </div>
                        <a href="#" class="remove-item">Remove</a>
                    </div>
                </div>
            @empty
                <p style="text-align:center;color:#777;margin:20px 0">{{__("Your cart is empty")}}</p>
            @endforelse
        </div>

        <!-- Order Summary -->
        <div class="card summary">
            <h3>{{__("Summary")}}</h3>

            <div class="summary-row">
                <span>{{__("Subtotal")}}</span>
                <span id="subtotal">${{ number_format($subtotal, 2) }}</span>
            </div>

            <div class="summary-row">
                <span>{{__("Shipping")}}</span>
                <span id="shipping">${{ number_format($setting->commission) }}</span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="total">EGP{{ number_format($subtotal + $setting->commission) }}</span>
            </div>

            <a href="{{ route('web.checkout') }}" class="btn-gradient">{{__("Proceed to Checkout")}}</a>
        </div>

    </div>

</main>
@endsection

@push('js')
<script>
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function() {
            const item = this.closest('.cart-item');
            const productId = item.getAttribute('data-id');
            const price = parseFloat(item.querySelector('span').innerText.replace('x $', ''));
            const qty = parseInt(this.value);

            // حساب المجموع الجزئي
            const itemTotal = (price * qty).toFixed(2);
            item.querySelector('.item-total').innerText = '$' + itemTotal;

            // تحديث الإجماليات
            updateTotals();

            // Ajax لحفظ الكمية في السيرفر
            fetch(`/cart/update/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: qty })
            });
        });
    });

    function updateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.cart-item .item-total').forEach(el => {
            subtotal += parseFloat(el.innerText.replace('$', '')) || 0;
        });

        document.getElementById('subtotal').innerText = '$' + subtotal.toFixed(2);
        const shipping = parseFloat(document.getElementById('shipping').innerText.replace('$', ''));
        document.getElementById('total').innerText = '$' + (subtotal + shipping).toFixed(2);
    }
</script>
@endpush
