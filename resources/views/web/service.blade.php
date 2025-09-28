@extends('web.layouts.app')

@section('content')
<style>
    /* نفس تنسيق اللوجن/ريجيستر */
    .page-centered {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
        background: #f8fafc;
        padding: 2rem;
    }

    .page-box {
        background: #ffffff;
        border-radius: 16px;
        padding: 2rem;
        width: 100%;
        max-width: 900px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .page-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .page-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 2rem;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .service-card {
        background: #f9fafb;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        background: #f1f5f9;
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .service-card h4 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #4f46e5;
    }

    .service-card p {
        font-size: 15px;
        color: #555;
        line-height: 1.6;
    }
</style>
    <main class="page-centered">
        <div class="page-box">
            <h2 class="page-title">{{ __('Our Services') }}</h2>

            <div class="services-grid">
                @foreach ($services as $service)
                    <div class="service-card">
                        <h4>{{ $service->name_ar }}</h4>
                        <p>{{ $service->desc_ar }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </main>
@endsection

