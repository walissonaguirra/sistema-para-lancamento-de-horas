@extends('layouts.app')

@section('title', 'Colaboradores')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Cadastros</div>
            <h2 class="page-title">
                <i class="ti ti-users me-1"></i> Colaboradores
            </h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Novo colaborador
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="card" data-ajax-list="{{ route('employees.index') }}">
    <div class="card-body border-bottom py-3">
        <form data-ajax-search>
            <div class="input-icon">
                <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por nome, e-mail ou CPF...">
            </div>
        </form>
    </div>
    <div data-ajax-target>
        @include('employees._table')
    </div>
</div>
@endsection
