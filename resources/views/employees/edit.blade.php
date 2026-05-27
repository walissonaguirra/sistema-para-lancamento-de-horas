@extends('layouts.app')

@section('title', 'Editar colaborador')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Colaboradores</div>
            <h2 class="page-title">
                <i class="ti ti-user-edit me-1"></i> Editar: {{ $employee->name }}
            </h2>
        </div>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.update', $employee) }}" data-ajax-form data-success="{{ route('employees.index') }}">
            @method('PUT')
            @include('employees._form')
        </form>
    </div>
</div>
@endsection
