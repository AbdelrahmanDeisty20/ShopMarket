@extends('web.layouts.app')
@section('content')
<style>
    .faq-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }
    h1{
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 2rem;
    }

    .faq-card {
        background: #fff; /* زي الخدمات */
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .faq-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .faq-q {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #4f46e5;
    }

    .faq-a {
        color: #555;
        font-size: 15px;
        line-height: 1.6;
    }
</style>
    <main class="container my-5 page-center">

        <h1 class="page-title">{{__("الاسئلة ")}}</h1>

        <div class="faq-grid">
            @foreach ($faqs as $faq)
                <div class="card faq-card fade-in">
                    <h4 class="faq-q">{{$faq->questions_ar}}</h4>
                    <p class="faq-a">{{$faq->answers_ar}}</p>
                </div>
            @endforeach
        </div>

    </main>
@endsection
