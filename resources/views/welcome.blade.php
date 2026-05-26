@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <h1 class="card-title h3 mb-3">{{ config('app.name', 'Laravel') }}</h1>
                    <p class="text-muted mb-4">
                        Sistema para lançamento de horas.
                    </p>

                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-primary">
                            {{ __('Acessar Dashboard') }}
                        </a>
                    @else
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                {{ __('Entrar') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                    {{ __('Cadastrar') }}
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
