@extends('layouts.app')

@section('title', 'Editar ponto')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">Pontos</div>
            <h2 class="page-title">
                <i class="ti ti-clock-edit me-1"></i> Editar ponto
            </h2>
        </div>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('time-entries.update', $timeEntry) }}" data-ajax-form data-success="{{ route('time-entries.index') }}">
            @method('PUT')
            @include('time-entries._form')
        </form>
    </div>
</div>
@endsection
