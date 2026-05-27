@csrf

<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label required">Nome</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-user"></i></span>
            <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="form-control" required>
        </div>
        <div class="invalid-feedback" data-error-for="name"></div>
    </div>

    <div class="col-md-6">
        <label class="form-label">E-mail</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-mail"></i></span>
            <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control">
        </div>
        <div class="invalid-feedback" data-error-for="email"></div>
    </div>

    <div class="col-md-6">
        <label class="form-label">CPF</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-id"></i></span>
            <input type="text" name="document" value="{{ old('document', $employee->document) }}" class="form-control" data-mask="cpf" placeholder="000.000.000-00">
        </div>
        <div class="invalid-feedback" data-error-for="document"></div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Cargo</label>
        <div class="input-icon">
            <span class="input-icon-addon"><i class="ti ti-briefcase"></i></span>
            <input type="text" name="position" value="{{ old('position', $employee->position) }}" class="form-control">
        </div>
        <div class="invalid-feedback" data-error-for="position"></div>
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <label class="form-check form-switch mb-2">
            <input type="hidden" name="active" value="0">
            <input type="checkbox" name="active" value="1" class="form-check-input" {{ old('active', $employee->active ?? true) ? 'checked' : '' }}>
            <span class="form-check-label">Colaborador ativo</span>
        </label>
    </div>
</div>

<div class="mt-4 d-flex gap-2 justify-content-end">
    <a href="{{ route('employees.index') }}" class="btn">Cancelar</a>
    <button type="submit" class="btn btn-primary" data-loading-text="Salvando...">
        <i class="ti ti-device-floppy me-1"></i> Salvar
    </button>
</div>
