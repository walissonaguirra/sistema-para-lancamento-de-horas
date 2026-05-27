<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Acesso') · {{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="d-flex flex-column bg-light">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="navbar-brand navbar-brand-autodark d-inline-flex align-items-center">
                    <i class="ti ti-clock-hour-4 text-primary me-2" style="font-size: 2rem; line-height: 1;"></i>
                    <span class="fs-3 fw-semibold">{{ config('app.name', 'Laravel') }}</span>
                </a>
            </div>

            @yield('content')
        </div>
    </div>
</body>
</html>
