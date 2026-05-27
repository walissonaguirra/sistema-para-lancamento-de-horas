@extends('layouts.app')

@section('title', 'Novo colaborador')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Colaboradores</div>
            <h2 class="page-title">
                <i class="ti ti-user-plus me-1"></i> Novo colaborador
            </h2>
        </div>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.store') }}" data-ajax-form data-success="{{ route('employees.index') }}">
            @include('employees._form')
        </form>
    </div>
</div>
@endsection
