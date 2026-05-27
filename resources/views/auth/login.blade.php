@extends('layouts.auth')

@section('title', 'Entrar')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Acesse sua conta</h2>

        <form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate
              data-ajax-form data-success="{{ url('/home') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-control"
                    placeholder="seu@email.com.br" required autofocus autocomplete="username">
                <div class="invalid-feedback" data-error-for="email"></div>
            </div>

            <div class="mb-2">
                <label class="form-label" for="password">
                    Senha
                    @if (Route::has('password.request'))
                        <span class="form-label-description">
                            <a href="{{ route('password.request') }}" tabindex="-1">Esqueci minha senha</a>
                        </span>
                    @endif
                </label>
                <div class="input-group input-group-flat">
                    <input id="password" type="password" name="password"
                        class="form-control"
                        placeholder="Sua senha" autocomplete="current-password" required>
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" title="Mostrar senha" data-show-password>
                            <i class="ti ti-eye"></i>
                        </a>
                    </span>
                </div>
                <div class="invalid-feedback d-block" data-error-for="password"></div>
            </div>

            <div class="mb-2">
                <label class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="form-check-label">Lembrar-me neste dispositivo</span>
                </label>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100" data-loading-text="Entrando...">
                    Entrar
                </button>
            </div>
        </form>
    </div>
</div>

@if (Route::has('register'))
    <div class="text-center text-secondary mt-3">
        Ainda não tem conta? <a href="{{ route('register') }}" tabindex="-1">Cadastre-se</a>
    </div>
@endif

@push('head')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('[data-show-password]');
        const input = document.getElementById('password');
        if (!toggle || !input) return;
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            toggle.innerHTML = showing
                ? '<i class="ti ti-eye"></i>'
                : '<i class="ti ti-eye-off"></i>';
        });
    });
</script>
@endpush
@endsection
