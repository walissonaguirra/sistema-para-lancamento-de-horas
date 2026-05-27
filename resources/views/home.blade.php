@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Visão geral</div>
            <h2 class="page-title">Dashboard</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('time-entries.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Lançar ponto
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Colaboradores ativos</div>
                    <div class="ms-auto text-primary"><i class="ti ti-users fs-2"></i></div>
                </div>
                <div class="h1 mb-0 mt-2">{{ $activeEmployees }}</div>
                <div class="text-secondary small">de {{ $totalEmployees }} cadastrados</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Pontos no mês</div>
                    <div class="ms-auto text-green"><i class="ti ti-calendar-month fs-2"></i></div>
                </div>
                <div class="h1 mb-0 mt-2">{{ $entriesThisMonth }}</div>
                <div class="text-secondary small">{{ now()->translatedFormat('F/Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Pontos hoje</div>
                    <div class="ms-auto text-orange"><i class="ti ti-clock-check fs-2"></i></div>
                </div>
                <div class="h1 mb-0 mt-2">{{ $entriesToday }}</div>
                <div class="text-secondary small">{{ now()->translatedFormat('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="ti ti-history me-1"></i> Últimos pontos lançados
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Colaborador</th>
                                <th>Data</th>
                                <th>Entrada</th>
                                <th>Saída</th>
                                <th>Horas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentEntries as $entry)
                                <tr>
                                    <td>{{ $entry->employee->name }}</td>
                                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                                    <td>{{ substr($entry->clock_in, 0, 5) }}</td>
                                    <td>{{ $entry->clock_out ? substr($entry->clock_out, 0, 5) : '—' }}</td>
                                    <td>{{ $entry->worked_hours !== null ? number_format($entry->worked_hours, 2, ',', '.').'h' : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        <i class="ti ti-mood-empty fs-2"></i><br>
                                        Nenhum ponto lançado ainda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
