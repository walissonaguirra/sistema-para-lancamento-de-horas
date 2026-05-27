<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TimeEntry;
use Illuminate\View\View;

/**
 * Controlador da tela inicial autenticada (dashboard).
 *
 * Apresenta estatísticas resumidas: total de colaboradores
 * ativos, pontos lançados no mês e no dia, além de uma lista
 * com os últimos lançamentos.
 */
class HomeController extends Controller
{
    /**
     * Define o middleware de autenticação para todas as rotas.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Renderiza o dashboard com os indicadores principais.
     */
    public function index(): View
    {
        $activeEmployees = Employee::where('active', true)->count();
        $totalEmployees = Employee::count();

        $entriesThisMonth = TimeEntry::whereBetween('date', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $entriesToday = TimeEntry::whereDate('date', now()->toDateString())->count();

        $recentEntries = TimeEntry::with('employee')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('home', compact(
            'activeEmployees',
            'totalEmployees',
            'entriesThisMonth',
            'entriesToday',
            'recentEntries',
        ));
    }
}
