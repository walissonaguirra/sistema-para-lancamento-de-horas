@extends('layouts.app')

@section('title', 'Meu perfil')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Conta</div>
            <h2 class="page-title">
                <i class="ti ti-user-circle me-1"></i> Meu perfil
            </h2>
        </div>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Dados pessoais</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" data-ajax-form data-success="{{ route('profile.edit') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label required">Nome</label>
                            <div class="input-icon">
                                <span class="input-icon-addon"><i class="ti ti-user"></i></span>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required autocomplete="name">
                            </div>
                            <div class="invalid-feedback" data-error-for="name"></div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label required">E-mail</label>
                            <div class="input-icon">
                                <span class="input-icon-addon"><i class="ti ti-mail"></i></span>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required autocomplete="email">
                            </div>
                            <div class="invalid-feedback" data-error-for="email"></div>
                        </div>
                    </div>

                    <h4 class="mt-4">Alterar senha</h4>
                    <p class="text-secondary">Preencha os campos abaixo apenas se desejar trocar sua senha.</p>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Senha atual</label>
                            <input type="password" name="current_password" class="form-control" autocomplete="current-password" placeholder="Sua senha atual">
                            <div class="invalid-feedback" data-error-for="current_password"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nova senha</label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password" placeholder="No mínimo 8 caracteres">
                            <div class="invalid-feedback" data-error-for="password"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirme a nova senha</label>
                            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" placeholder="Repita a nova senha">
                            <div class="invalid-feedback" data-error-for="password_confirmation"></div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" data-loading-text="Salvando...">
                            <i class="ti ti-device-floppy me-1"></i> Salvar alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <span class="avatar avatar-xl bg-primary-lt mb-3">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <h3 class="mb-1">{{ $user->name }}</h3>
                <div class="text-secondary">{{ $user->email }}</div>
                <div class="mt-3 text-secondary small">
                    <i class="ti ti-calendar me-1"></i>
                    Conta criada em {{ $user->created_at?->translatedFormat('d \d\e F \d\e Y') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
