@extends('layouts.auth')

@section('title', 'Recuperar senha')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-3">Esqueci minha senha</h2>
        <p class="text-secondary text-center mb-4">
            Informe seu e-mail e enviaremos um link para você redefinir sua senha.
        </p>

        @if (session('status'))
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="seu@email.com.br" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Enviar link de recuperação
                </button>
            </div>
        </form>
    </div>
</div>

<div class="text-center text-secondary mt-3">
    <a href="{{ route('login') }}" tabindex="-1">Voltar para login</a>
</div>
@endsection
