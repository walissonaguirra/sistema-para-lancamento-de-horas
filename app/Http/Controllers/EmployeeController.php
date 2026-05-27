<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Rules\Cpf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controlador responsável pelo CRUD de colaboradores.
 *
 * Todas as ações exigem usuário autenticado. As ações de listagem,
 * cadastro, edição e remoção respondem tanto requisições HTML
 * tradicionais quanto requisições AJAX (JSON / partial HTML).
 */
class EmployeeController extends Controller
{
    /**
     * Define o middleware de autenticação para todas as rotas.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Lista os colaboradores com filtro de busca textual.
     *
     * Retorna o partial `_table` quando a requisição é AJAX.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $employees = Employee::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%")
                    ->orWhere('document', 'ilike', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return view('employees._table', compact('employees'));
        }

        return view('employees.index', compact('employees', 'search'));
    }

    /**
     * Exibe o formulário de cadastro de um novo colaborador.
     */
    public function create(): View
    {
        return view('employees.create', ['employee' => new Employee()]);
    }

    /**
     * Persiste um novo colaborador a partir dos dados validados.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $employee = Employee::create($this->validated($request));

        return $this->successResponse(
            $request,
            'Colaborador cadastrado com sucesso.',
            route('employees.index'),
            $employee,
        );
    }

    /**
     * Exibe o formulário de edição do colaborador informado.
     */
    public function edit(Employee $employee): View
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Atualiza o colaborador informado com os dados validados.
     */
    public function update(Request $request, Employee $employee): JsonResponse|RedirectResponse
    {
        $employee->update($this->validated($request, $employee->id));

        return $this->successResponse(
            $request,
            'Colaborador atualizado com sucesso.',
            route('employees.index'),
            $employee,
        );
    }

    /**
     * Remove o colaborador informado.
     *
     * A exclusão remove em cascata todos os lançamentos de ponto
     * associados, conforme definido na FK da tabela `time_entries`.
     */
    public function destroy(Request $request, Employee $employee): JsonResponse|RedirectResponse
    {
        $employee->delete();

        return $this->successResponse(
            $request,
            'Colaborador removido com sucesso.',
            route('employees.index'),
        );
    }

    /**
     * Valida os dados do colaborador.
     *
     * Aceita um ID a ser ignorado nas regras de unicidade para
     * que o `update` funcione corretamente sem conflitar com o
     * próprio registro.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $unique = fn (string $column) => 'unique:employees,'.$column.($ignoreId ? ",{$ignoreId}" : '');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', $unique('email')],
            'document' => ['nullable', 'string', 'max:14', new Cpf(), $unique('document')],
            'position' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['active'] = $request->boolean('active');

        return $data;
    }

    /**
     * Padroniza a resposta de sucesso entre HTML e JSON.
     */
    private function successResponse(Request $request, string $status, string $redirect, mixed $payload = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => $status,
                'redirect' => $redirect,
                'data' => $payload,
            ]);
        }

        return redirect($redirect)->with('status', $status);
    }
}
