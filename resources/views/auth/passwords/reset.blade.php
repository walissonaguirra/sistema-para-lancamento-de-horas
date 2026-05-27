@extends('layouts.auth')

@section('title', 'Redefinir senha')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Redefinir senha</h2>

        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="seu@email.com.br" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Nova senha</label>
                <input id="password" type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="No mínimo 8 caracteres" required autocomplete="new-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Confirme a nova senha</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="form-control" placeholder="Repita a senha" required autocomplete="new-password">
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Redefinir senha
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
