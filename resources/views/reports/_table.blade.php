<div class="table-responsive">
    <table class="table table-vcenter card-table">
        <thead>
            <tr>
                <th>Colaborador</th>
                <th>Data</th>
                <th><i class="ti ti-login me-1"></i>Entrada</th>
                <th><i class="ti ti-logout me-1"></i>Saída</th>
                <th>Horas</th>
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($timeEntries as $entry)
                <tr>
                    <td>{{ $entry->employee->name }}</td>
                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                    <td>{{ substr($entry->clock_in, 0, 5) }}</td>
                    <td>{{ $entry->clock_out ? substr($entry->clock_out, 0, 5) : '—' }}</td>
                    <td>{{ $entry->worked_hours !== null ? number_format($entry->worked_hours, 2, ',', '.').'h' : '—' }}</td>
                    <td class="text-secondary">{{ $entry->notes ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-5">
                        <i class="ti ti-mood-empty fs-1 d-block mb-2"></i>
                        Nenhum ponto encontrado no período.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($timeEntries->hasPages())
    <div class="card-footer d-flex justify-content-end">
        {{ $timeEntries->links() }}
    </div>
@endif
