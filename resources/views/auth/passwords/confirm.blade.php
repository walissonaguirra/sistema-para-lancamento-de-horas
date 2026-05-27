@extends('layouts.auth')

@section('title', 'Confirmar senha')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-3">Confirme sua senha</h2>
        <p class="text-secondary text-center mb-4">Por segurança, informe sua senha novamente para continuar.</p>

        <form method="POST" action="{{ route('password.confirm') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label" for="password">Senha</label>
                <input id="password" type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Sua senha" required autofocus autocomplete="current-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">Confirmar</button>
            </div>
        </form>
    </div>
</div>
@endsection
