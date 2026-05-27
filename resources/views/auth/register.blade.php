@extends('layouts.auth')

@section('title', 'Cadastrar')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Crie sua conta</h2>

        <form method="POST" action="{{ route('register') }}" autocomplete="off" novalidate
              data-ajax-form data-success="{{ url('/home') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="name">Nome</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                    class="form-control" placeholder="Seu nome completo" required autofocus>
                <div class="invalid-feedback" data-error-for="name"></div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-control" placeholder="seu@email.com.br" required autocomplete="username">
                <div class="invalid-feedback" data-error-for="email"></div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Senha</label>
                <input id="password" type="password" name="password"
                    class="form-control" placeholder="No mínimo 8 caracteres" required autocomplete="new-password">
                <div class="invalid-feedback" data-error-for="password"></div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Confirme a senha</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="form-control" placeholder="Repita a senha" required autocomplete="new-password">
                <div class="invalid-feedback" data-error-for="password_confirmation"></div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100" data-loading-text="Criando...">
                    Criar conta
                </button>
            </div>
        </form>
    </div>
</div>

<div class="text-center text-secondary mt-3">
    Já tem conta? <a href="{{ route('login') }}" tabindex="-1">Entrar</a>
</div>
@endsection
