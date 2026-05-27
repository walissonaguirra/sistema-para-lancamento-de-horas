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
                <th class="w-1"></th>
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
                    <td class="text-secondary">{{ \Illuminate\Support\Str::limit($entry->notes, 40) ?: '—' }}</td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('time-entries.edit', $entry) }}" class="btn btn-icon" aria-label="Editar" title="Editar">
                                <i class="ti ti-edit text-secondary"></i>
                            </a>
                            <button type="button"
                                class="btn btn-icon"
                                data-delete="{{ route('time-entries.destroy', $entry) }}"
                                data-delete-message="Esta ação removerá o lançamento selecionado."
                                aria-label="Remover"
                                title="Remover">
                                <i class="ti ti-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-5">
                        <i class="ti ti-clock-off fs-1 d-block mb-2"></i>
                        Nenhum ponto lançado.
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
