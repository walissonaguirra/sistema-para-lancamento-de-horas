<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TimeEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Rap2hpoutre\FastExcel\FastExcel;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controlador responsável pela exibição e exportação de relatórios.
 *
 * Apresenta os lançamentos de ponto agrupados por período, com
 * filtros por colaborador, faixa de datas e ordenação configurável.
 * Suporta exportação em XLSX e PDF, além de paginação via AJAX.
 */
class ReportController extends Controller
{
    /**
     * Define o middleware de autenticação para todas as rotas.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Exibe o relatório com filtros e paginação.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $timeEntries = $this->query($filters)->paginate(25)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return view('reports._table', compact('timeEntries'));
        }

        $employees = Employee::orderBy('name')->get();

        return view('reports.index', compact('timeEntries', 'employees', 'filters'));
    }

    /**
     * Exporta o relatório filtrado em formato XLSX.
     */
    public function exportXlsx(Request $request): Response
    {
        $filters = $this->filters($request);

        $rows = $this->query($filters)->get()->map(fn (TimeEntry $entry) => [
            'Colaborador' => $entry->employee->name,
            'Data' => $entry->date->format('d/m/Y'),
            'Entrada' => substr($entry->clock_in, 0, 5),
            'Saída' => $entry->clock_out ? substr($entry->clock_out, 0, 5) : '-',
            'Horas' => $entry->worked_hours !== null ? number_format($entry->worked_hours, 2, ',', '.') : '-',
            'Observação' => $entry->notes,
        ]);

        $filename = 'relatorio-pontos-'.now()->format('Ymd-His').'.xlsx';

        return (new FastExcel($rows))->download($filename);
    }

    /**
     * Exporta o relatório filtrado em formato PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $filters = $this->filters($request);
        $timeEntries = $this->query($filters)->get();

        $pdf = Pdf::loadView('reports.pdf', compact('timeEntries', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('relatorio-pontos-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * Normaliza os filtros vindos da requisição.
     *
     * Quando datas não forem informadas, considera o mês corrente.
     * Aceita ordenação apenas por `name` ou `date`; direção apenas
     * `asc` ou `desc`.
     *
     * @return array<string, string|null>
     */
    private function filters(Request $request): array
    {
        return [
            'employee_id' => $request->query('employee_id'),
            'start' => $request->query('start') ?: now()->startOfMonth()->toDateString(),
            'end' => $request->query('end') ?: now()->endOfMonth()->toDateString(),
            'sort' => in_array($request->query('sort'), ['name', 'date'], true) ? $request->query('sort') : 'date',
            'direction' => $request->query('direction') === 'asc' ? 'asc' : 'desc',
        ];
    }

    /**
     * Monta a query base do relatório a partir dos filtros.
     *
     * @param  array<string, string|null>  $filters
     */
    private function query(array $filters): Builder
    {
        $query = TimeEntry::query()
            ->with('employee')
            ->whereBetween('date', [
                Carbon::parse($filters['start'])->startOfDay(),
                Carbon::parse($filters['end'])->endOfDay(),
            ])
            ->when(
                $filters['employee_id'],
                fn ($q) => $q->where('employee_id', $filters['employee_id'])
            );

        if ($filters['sort'] === 'name') {
            $query->join('employees', 'employees.id', '=', 'time_entries.employee_id')
                ->orderBy('employees.name', $filters['direction'])
                ->orderBy('time_entries.date', $filters['direction'])
                ->select('time_entries.*');
        } else {
            $query->orderBy('date', $filters['direction'])
                ->orderBy('clock_in', $filters['direction']);
        }

        return $query;
    }
}
