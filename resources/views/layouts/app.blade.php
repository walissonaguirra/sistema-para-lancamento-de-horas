<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Início') · {{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('head')
</head>
<body>
    <div class="page">
        @auth
            <header class="navbar navbar-expand-md d-print-none">
                <div class="container-xl">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                        <a href="{{ url('/home') }}" class="d-flex align-items-center">
                            <i class="ti ti-clock-hour-4 me-2 fs-2"></i>
                            <span>{{ config('app.name', 'Laravel') }}</span>
                        </a>
                    </h1>
                    <div class="navbar-nav flex-row order-md-last align-items-center">
                        <a href="{{ route('profile.edit') }}"
                            class="nav-link d-flex align-items-center lh-1 p-0 px-2"
                            title="Editar meu perfil">
                            <span class="avatar avatar-sm bg-primary-lt">
                                {{ strtoupper(mb_substr(Auth::user()->name ?? '?', 0, 1)) }}
                            </span>
                            <div class="d-none d-md-block ps-2">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="mt-1 small text-secondary">{{ Auth::user()->email }}</div>
                            </div>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="ms-2 d-flex">
                            @csrf
                            <button type="submit"
                                class="btn btn-icon"
                                title="Sair">
                                <i class="ti ti-logout text-danger"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <header class="navbar-expand-md">
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <div class="navbar">
                        <div class="container-xl">
                            <ul class="navbar-nav">
                                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('home') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <i class="ti ti-dashboard"></i>
                                        </span>
                                        <span class="nav-link-title">Dashboard</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('employees.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <i class="ti ti-users"></i>
                                        </span>
                                        <span class="nav-link-title">Colaboradores</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('time-entries.*') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('time-entries.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <i class="ti ti-clock-edit"></i>
                                        </span>
                                        <span class="nav-link-title">Lançamento de Pontos</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('reports.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <i class="ti ti-report-analytics"></i>
                                        </span>
                                        <span class="nav-link-title">Relatórios</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
        @endauth

        <div class="page-wrapper">
            @hasSection('page-header')
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        @yield('page-header')
                    </div>
                </div>
            @endif

            <div class="page-body">
                <div class="container-xl">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <div class="d-flex">
                                <div><i class="ti ti-circle-check me-2"></i></div>
                                <div>{{ session('status') }}</div>
                            </div>
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
