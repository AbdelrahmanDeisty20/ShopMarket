@extends('web.layouts.app')
@section('content')
    <style>
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .about-hero {
            padding: 30px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .about-img {
            max-height: 320px;
            border-radius: 12px;
            object-fit: cover;
        }

        .section-title {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .sections {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .feature {
            flex: 1 1 calc(33.333% - 20px);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            background: #fff;
        }

        .feature h4 {
            margin-bottom: 10px;
            font-weight: bold;
        }

        .text-muted {
            color: var(--muted);
            font-size: 14px;
        }

        .btn-gradient {
            /* display: inline-block; */
            padding: 10px 24px;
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
            text-decoration: none;
        }

        .btn-gradient:hover {
            opacity: .9;
            transform: translateY(-2px);
        }
    </style>
    <main class="container page-center">

        <h1 class="page-title">{{ __('About Us') }}</h1>

        <!-- القسم الأول -->
        <section class="about-hero card fade-in">
            <div class="row align-items-center">
                <div class="col-md-6 text-center mb-4 mb-md-0">
                    <img src="{{ asset('storage/'.$setting->home_image) }}" alt="about image" class="about-img shadow" width="50px" height="80px">
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <h2>{{ __('Who We Are') }}</h2>
                    <p class="text-muted">{{ $setting->{'who_we_'.app()->getLocale()} }}</p>
                    <a href="{{ route('web.service') }}" class="btn-gradient mt-3">
                        {{ __('Our Services') }}
                    </a>
                </div>
            </div>
        </section>

        <!-- Mission / Vision / Values -->
        <section class="mt-5">
            <h3 class="section-title">{{ __('Our politic') }}</h3>
            <div class="sections">
                <div class="feature card fade-in">
                    <h4>{{ __('Our Mission') }}</h4>
                    <p class="text-muted">{{ $setting->{'mission_'.app()->getLocale()} }}</p>
                </div>
                <div class="feature card fade-in">
                    <h4>{{ __('Our Vision') }}</h4>
                    <p class="text-muted">{{ $setting->{'vision_'.app()->getLocale()} }}</p>
                </div>
                <div class="feature card fade-in">
                    <h4>{{ __('Our Values') }}</h4>
                    <p class="text-muted">{{ $setting->{"value_".app()->getLocale()} }}</p>
                </div>
            </div>
        </section>

        <!-- Team -->

        <section class="mt-5">
            <h3 class="section-title">{{ __('Our Team') }}</h3>
            <div class="sections">
                <div class="feature card fade-in">
                    <h4>{{ __('CEO') }}</h4>
                    <p class="text-muted">{{ $setting->{"ceo_".app()->getLocale()} }}</p>
                </div>
                <div class="feature card fade-in">
                    <h4>{{ __('Product') }}</h4>
                    <p class="text-muted">{{ $setting->{"product_".app()->getLocale()} }}</p>
                </div>
                <div class="feature card fade-in">
                    <h4>{{ __('Support') }}</h4>
                    <p class="text-muted">{{ $setting->{"support_".app()->getLocale()} }}</p>
                </div>
            </div>
        </section>

    </main>
@endsection
