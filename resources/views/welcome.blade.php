@extends('layouts.app')

@section('title', 'Bem-vindo')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body text-center p-5">
                <i class="ti ti-clock-hour-4 text-primary" style="font-size: 4rem; line-height: 1;"></i>
                <h1 class="card-title h2 mt-3 mb-2">{{ config('app.name', 'Laravel') }}</h1>
                <p class="text-secondary mb-4">
                    Sistema para lançamento de horas.<br>
                    Cadastre colaboradores, registre pontos e gere relatórios.
                </p>

                @auth
                    <a href="{{ url('/home') }}" class="btn btn-primary">
                        <i class="ti ti-dashboard me-1"></i> Acessar dashboard
                    </a>
                @else
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="ti ti-login me-1"></i> Entrar
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn">
                                <i class="ti ti-user-plus me-1"></i> Cadastrar
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
