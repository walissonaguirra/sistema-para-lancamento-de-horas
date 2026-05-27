@csrf

<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label required">Colaborador</label>
        <select name="employee_id" data-select required>
            <option value="">Selecione...</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" {{ (string) old('employee_id', $timeEntry->employee_id) === (string) $employee->id ? 'selected' : '' }}>
                    {{ $employee->name }}{{ $employee->position ? ' — '.$employee->position : '' }}
                </option>
            @endforeach
        </select>
        <div class="invalid-feedback" data-error-for="employee_id"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label required">Data</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-calendar"></i></span>
            <input type="text" name="date" value="{{ old('date', $timeEntry->date instanceof \DateTimeInterface ? $timeEntry->date->format('Y-m-d') : $timeEntry->date) }}" class="form-control" data-datepicker="date" required>
        </div>
        <div class="invalid-feedback" data-error-for="date"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label required">Entrada</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-login"></i></span>
            <input type="text" name="clock_in" value="{{ old('clock_in', $timeEntry->clock_in ? substr($timeEntry->clock_in, 0, 5) : '') }}" class="form-control" data-datepicker="time" placeholder="08:00" required>
        </div>
        <div class="invalid-feedback" data-error-for="clock_in"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label">Saída</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-logout"></i></span>
            <input type="text" name="clock_out" value="{{ old('clock_out', $timeEntry->clock_out ? substr($timeEntry->clock_out, 0, 5) : '') }}" class="form-control" data-datepicker="time" placeholder="17:00">
        </div>
        <div class="invalid-feedback" data-error-for="clock_out"></div>
    </div>

    <div class="col-12">
        <label class="form-label">Observação</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $timeEntry->notes) }}</textarea>
        <div class="invalid-feedback" data-error-for="notes"></div>
    </div>
</div>

<div class="mt-4 d-flex gap-2 justify-content-end">
    <a href="{{ route('time-entries.index') }}" class="btn">Cancelar</a>
    <button type="submit" class="btn btn-primary" data-loading-text="Salvando...">
        <i class="ti ti-device-floppy me-1"></i> Salvar
    </button>
</div>
