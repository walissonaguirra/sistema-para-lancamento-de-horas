<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TimeEntryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Web
|--------------------------------------------------------------------------
|
| Define a estrutura de rotas da aplicação. Visitantes acessam a
| landing em `/`; usuários autenticados acessam o dashboard e os
| módulos de colaboradores, lançamentos e relatórios.
|
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('employees', EmployeeController::class)->except('show');

    Route::resource('time-entries', TimeEntryController::class)
        ->except('show')
        ->parameters(['time-entries' => 'timeEntry']);

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export/xlsx', [ReportController::class, 'exportXlsx'])->name('export.xlsx');
        Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
    });
});
