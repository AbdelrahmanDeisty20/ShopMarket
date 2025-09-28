@extends('web.layouts.app')

@section('content')
<main class="container py-5 text-center">
    <h1 style="color:#28a745">✅ {{ __('Payment Successful!') }}</h1>
    <p>{{ __('Thank you for your order.') }}</p>
    <a href="{{ route('web.shop') }}" class="btn btn-primary">{{ __('Back to shop') }}</a>
</main>
@endsection
