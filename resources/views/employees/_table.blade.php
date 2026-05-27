<div class="table-responsive">
    <table class="table table-vcenter card-table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>CPF</th>
                <th>Cargo</th>
                <th>Status</th>
                <th class="w-1"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-sm bg-primary-lt me-2">
                                {{ strtoupper(mb_substr($employee->name, 0, 1)) }}
                            </span>
                            {{ $employee->name }}
                        </div>
                    </td>
                    <td>{{ $employee->email ?: '—' }}</td>
                    <td>{{ $employee->document ?: '—' }}</td>
                    <td>{{ $employee->position ?: '—' }}</td>
                    <td>
                        @if ($employee->active)
                            <span class="badge bg-success-lt"><i class="ti ti-circle-check me-1"></i> Ativo</span>
                        @else
                            <span class="badge bg-secondary-lt"><i class="ti ti-circle-x me-1"></i> Inativo</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-icon" aria-label="Editar" title="Editar">
                                <i class="ti ti-edit text-secondary"></i>
                            </a>
                            <button type="button"
                                class="btn btn-icon"
                                data-delete="{{ route('employees.destroy', $employee) }}"
                                data-delete-message="Esta ação removerá também os pontos associados."
                                aria-label="Remover"
                                title="Remover">
                                <i class="ti ti-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-5">
                        <i class="ti ti-users-off fs-1 d-block mb-2"></i>
                        Nenhum colaborador encontrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($employees->hasPages())
    <div class="card-footer d-flex justify-content-end">
        {{ $employees->links() }}
    </div>
@endif
