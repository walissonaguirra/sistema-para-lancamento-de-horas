@extends('layouts.app')

@section('title', 'Pontos')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Movimentações</div>
            <h2 class="page-title">
                <i class="ti ti-clock-edit me-1"></i> Lançamento de Pontos
            </h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('time-entries.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Lançar ponto
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="card" data-ajax-list="{{ route('time-entries.index') }}">
    <div class="card-body border-bottom py-3">
        <form data-ajax-search>
            <label class="form-label mb-1">Colaborador</label>
            <select name="employee_id" data-select>
                <option value="">Todos os colaboradores</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ (string) $employeeId === (string) $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
    <div data-ajax-target>
        @include('time-entries._table')
    </div>
</div>
@endsection
