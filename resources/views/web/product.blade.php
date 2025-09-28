@extends('web.layouts.app')
@section('content')
    <style>
        .product-detail-card {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .prod-img {
            max-height: 400px;
            border-radius: 12px;
            object-fit: cover;
        }

        .prod-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .prod-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        .prod-desc {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .prod-price {
            font-size: 22px;
            font-weight: bold;
            color: #10b981;
            /* أخضر جميل */
            margin: 20px 0;
        }

        .btn-gradient {
            display: inline-block;
            padding: 12px 30px;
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
    </style>
    <main class="container page-center">

        <div class="card product-detail-card fade-in">
            <div class="row align-items-center">
                <!-- صورة المنتج -->
                <div class="col-md-5 text-center mb-4 mb-md-0">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name_en }}"
                        class="img-fluid prod-img shadow">
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-7 text-center text-md-start">
                    <h2 class="prod-title">{{ $product->name_en }}</h2>
                    <h5 class="prod-subtitle">{{ $product->name_ar }}</h5>

                    <p class="prod-desc">{{ $product->desc_en }}</p>
                    <p class="prod-desc text-muted">{{ $product->desc_ar }}</p>

                    <p><strong>Category:</strong> {{ $product->category->name_ar ?? 'No Category' }}</p>
                    <p><strong>Available Quantity:</strong> {{ $product->quantity }}</p>

                    <h3 class="prod-price">${{ $product->price }}</h3>

                    <form method="GET" action="{{ route('web.addCart', $product->id) }}">
                        @csrf
                        <button type="submit" class="btn-gradient px-4">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </main>
@endsection
