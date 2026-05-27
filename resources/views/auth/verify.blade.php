@extends('layouts.auth')

@section('title', 'Verifique seu e-mail')

@section('content')
<div class="card card-md">
    <div class="card-body text-center">
        <h2 class="h2 mb-3">Verifique seu e-mail</h2>
        <p class="text-secondary mb-4">
            Enviamos um link de verificação para o seu e-mail.<br>
            Se não recebeu, podemos enviar novamente.
        </p>

        @if (session('resent'))
            <div class="alert alert-success" role="alert">
                Um novo link de verificação foi enviado para o seu e-mail.
            </div>
        @endif

        <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Reenviar link</button>
        </form>
    </div>
</div>
@endsection
