<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TimeEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controlador responsável pelo CRUD de lançamentos de ponto.
 *
 * Todas as ações exigem usuário autenticado. As listagens podem
 * retornar HTML completo ou apenas o partial `_table` quando a
 * requisição é AJAX, viabilizando busca/paginação dinâmica.
 */
class TimeEntryController extends Controller
{
    /**
     * Define o middleware de autenticação para todas as rotas.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Lista os lançamentos com filtro opcional por colaborador.
     */
    public function index(Request $request): View
    {
        $employeeId = $request->query('employee_id');

        $timeEntries = TimeEntry::query()
            ->with('employee')
            ->when($employeeId, fn ($q) => $q->where('employee_id', $employeeId))
            ->orderByDesc('date')
            ->orderBy('clock_in')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return view('time-entries._table', compact('timeEntries'));
        }

        $employees = Employee::orderBy('name')->get();

        return view('time-entries.index', compact('timeEntries', 'employees', 'employeeId'));
    }

    /**
     * Exibe o formulário para um novo lançamento.
     *
     * Apenas colaboradores ativos são oferecidos no select.
     */
    public function create(): View
    {
        return view('time-entries.create', [
            'timeEntry' => new TimeEntry(['date' => now()->toDateString()]),
            'employees' => Employee::where('active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Persiste um novo lançamento de ponto.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        TimeEntry::create($this->validated($request));

        return $this->successResponse($request, 'Ponto lançado com sucesso.', route('time-entries.index'));
    }

    /**
     * Exibe o formulário de edição do lançamento informado.
     */
    public function edit(TimeEntry $timeEntry): View
    {
        return view('time-entries.edit', [
            'timeEntry' => $timeEntry,
            'employees' => Employee::orderBy('name')->get(),
        ]);
    }

    /**
     * Atualiza o lançamento informado com os dados validados.
     */
    public function update(Request $request, TimeEntry $timeEntry): JsonResponse|RedirectResponse
    {
        $timeEntry->update($this->validated($request));

        return $this->successResponse($request, 'Ponto atualizado com sucesso.', route('time-entries.index'));
    }

    /**
     * Remove o lançamento informado.
     */
    public function destroy(Request $request, TimeEntry $timeEntry): JsonResponse|RedirectResponse
    {
        $timeEntry->delete();

        return $this->successResponse($request, 'Ponto removido com sucesso.', route('time-entries.index'));
    }

    /**
     * Valida os campos de um lançamento.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'clock_in' => ['required', 'date_format:H:i'],
            'clock_out' => ['nullable', 'date_format:H:i', 'after_or_equal:clock_in'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * Padroniza a resposta de sucesso entre HTML e JSON.
     */
    private function successResponse(Request $request, string $status, string $redirect): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => $status,
                'redirect' => $redirect,
            ]);
        }

        return redirect($redirect)->with('status', $status);
    }
}
