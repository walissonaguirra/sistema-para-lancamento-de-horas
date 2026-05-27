@extends('layouts.app')

@section('title', 'Lançar ponto')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Pontos</div>
            <h2 class="page-title">
                <i class="ti ti-clock-plus me-1"></i> Lançar ponto
            </h2>
        </div>
    </div>
@endsection

@section('content')
@if ($employees->isEmpty())
    <div class="empty">
        <div class="empty-icon">
            <i class="ti ti-users-off fs-1"></i>
        </div>
        <p class="empty-title">Nenhum colaborador ativo</p>
        <p class="empty-subtitle text-secondary">
            Cadastre um colaborador antes de lançar pontos.
        </p>
        <div class="empty-action">
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="ti ti-user-plus me-1"></i> Cadastrar colaborador
            </a>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('time-entries.store') }}" data-ajax-form data-success="{{ route('time-entries.index') }}">
                @include('time-entries._form')
            </form>
        </div>
    </div>
@endif
@endsection
