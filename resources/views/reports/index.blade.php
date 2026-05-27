@extends('layouts.app')

@section('title', 'Relatórios')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Análise</div>
            <h2 class="page-title">
                <i class="ti ti-report-analytics me-1"></i> Relatório de Pontos
            </h2>
        </div>
        <div class="col-auto ms-auto">
            <div class="btn-list">
                <button type="button" class="btn"
                    data-download="{{ route('reports.export.xlsx') }}"
                    data-download-params="#reportFilters"
                    data-download-filename="relatorio-pontos.xlsx"
                    data-loading-text="Gerando...">
                    <i class="ti ti-file-spreadsheet text-success me-1"></i> Exportar Excel
                </button>
                <button type="button" class="btn"
                    data-download="{{ route('reports.export.pdf') }}"
                    data-download-params="#reportFilters"
                    data-download-filename="relatorio-pontos.pdf"
                    data-loading-text="Gerando...">
                    <i class="ti ti-file-type-pdf text-danger me-1"></i> Exportar PDF
                </button>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div data-ajax-list="{{ route('reports.index') }}">
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title"><i class="ti ti-filter me-1"></i> Filtros</h3>
        </div>
        <div class="card-body">
            <form id="reportFilters" data-ajax-search class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">De</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="ti ti-calendar-event"></i></span>
                        <input type="text" name="start" value="{{ $filters['start'] }}" class="form-control" data-datepicker="date">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Até</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="ti ti-calendar-event"></i></span>
                        <input type="text" name="end" value="{{ $filters['end'] }}" class="form-control" data-datepicker="date">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Colaborador</label>
                    <select name="employee_id" data-select>
                        <option value="">Todos</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" {{ (string) $filters['employee_id'] === (string) $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Ordenar por</label>
                    <select name="sort" data-select>
                        <option value="date" {{ $filters['sort'] === 'date' ? 'selected' : '' }}>Data</option>
                        <option value="name" {{ $filters['sort'] === 'name' ? 'selected' : '' }}>Nome</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Direção</label>
                    <select name="direction" data-select>
                        <option value="desc" {{ $filters['direction'] === 'desc' ? 'selected' : '' }}>↓</option>
                        <option value="asc" {{ $filters['direction'] === 'asc' ? 'selected' : '' }}>↑</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary" data-loading-text="Aplicando...">
                        <i class="ti ti-filter-check me-1"></i> Aplicar filtros
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div data-ajax-target>
            @include('reports._table')
        </div>
    </div>
</div>
@endsection
