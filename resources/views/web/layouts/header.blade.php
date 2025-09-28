<!Doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $setting->{'web_name_' . app()->getLocale()} }}</title>

    <link rel="stylesheet" href="{{ asset('web/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('web/css/ar.css') }}" />
</head>

<body>
