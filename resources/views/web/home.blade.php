@extends('web.layouts.app')

@section('content')
<style>
    .hero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        align-items: center;
        margin-bottom: 60px;
    }

    @media(max-width: 768px) {
        .hero {
            grid-template-columns: 1fr;
        }
    }

    .hero-left h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
    }

    .hero-left p {
        font-size: 1.1rem;
        margin-bottom: 20px;
        color: #555;
        line-height: 1.5;
    }

    .hero-left .btn-gradient {
        padding: 12px 25px;
        font-weight: bold;
        border-radius: 8px;
    }

    .hero-right img {
        width: 100%;
        border-radius: 12px;
        object-fit: cover;
    }

    .about h2, .popular h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 25px;
        color: #333;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
        gap: 20px;
        text-align: center;
        margin-bottom: 50px;
        justify-items: center;
    }

    .feature img {
        width: 60px;
        margin-bottom: 12px;
    }

    .feature h3 {
        font-size: 1.2rem;
        margin-bottom: 8px;
        color: #333;
    }

    .feature p {
        font-size: 0.95rem;
        color: #555;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
        gap: 20px;
    }

    .product-grid .card {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-grid .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }

    .product-grid .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .product-grid .card h3 {
        font-size: 1.1rem;
        margin-bottom: 8px;
        color: #333;
    }

    .product-grid .card p {
        font-size: 0.9rem;
        color: #555;
        flex-grow: 1;
    }

    .product-grid .card .price {
        font-weight: bold;
        margin: 12px 0;
        color: #333;
    }

    .product-grid .card .actions {
        display: flex;
        gap: 10px;
    }

    .btn-gradient {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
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
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-left">
            <h1>{{__("Welcome to MegaShop")}}</h1>
            <p>
                {{$setting->{'home_desc_'.app()->getLocale()} }}
            </p>
            <a href="{{route('web.shop')}}" class="btn-gradient">
                {{__('Start shopping')}}
            </a>
        </div>
        <div class="hero-right">
            <img src="{{ asset('storage/'.$setting->home_image) }}" alt="MegaShop" style="width: 150px; height: 150px;">
        </div>

    </section>

    <!-- About / Services Section -->
    <section class="about">
       <h2>{{__("لماذا تختار ميجاشوب")}}</h2>
        <div class="features">
            <div class="feature">
                <img src="{{ asset('web/assets/icons/truck.png') }}" alt="Fast Shipping">
                <h3>{{__('Fast Shipping')}}</h3>
                <p>{{__('Get your orders delivered within 2–4 days across Egypt.')}}</p>
            </div>
            <div class="feature">
                <img src="{{ asset('web/assets/icons/secure.png') }}" alt="Secure Payments">
                <h3>{{__('Secure Payments')}}</h3>
                <p>{{__("We use trusted providers to ensure safe transactions every time.")}}</p>
            </div>
            <div class="feature">
                <img src="{{ asset('web/assets/icons/support.png') }}" alt="24/7 Support">
                <h3>{{__("24/7 Support")}}</h3>
                <p>{{__('Our team is always here to help with any questions.')}}</p>
            </div>
        </div>
    </section>

    <!-- Popular Products -->
    <section class="popular">
        <h2>{{__("Popular Products")}}</h2>
        <p class="section-subtitle" style="text-align:center;color:#555;margin-bottom:20px;">Top picks loved by our customers</p>
        <div class="product-grid">
            @foreach ($products as $product)
                <div class="card fade-in">
                    <img src="{{ $product->image_path }}" alt="{{ $product->name }}">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->desc }}</p>
                    <div class="price">{{ $product->price }} EGP</div>
                    <div class="actions">
                        <a href="" class="btn-gradient small">{{__('View Details')}}</a>
                        <button class="btn-gradient small add-to-cart" data-id="{{ $product->id }}">
                            {{__("Add to Cart")}}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</main>
@endsection
