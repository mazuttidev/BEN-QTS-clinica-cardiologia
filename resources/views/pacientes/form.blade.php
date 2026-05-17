<div class="field-grid">
    <div class="form-group">
        <label class="form-label" for="cpf">CPF <span class="required">*</span></label>
        <input
            type="text"
            id="cpf"
            name="cpf"
            class="form-control {{ $errors->has('cpf') ? 'is-invalid' : '' }}"
            maxlength="14"
            placeholder="000.000.000-00"
            value="{{ old('cpf', $paciente->cpf ?? '') }}"
            autocomplete="off"
        >
        @error('cpf')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="nome">Nome <span class="required">*</span></label>
        <input
            type="text"
            id="nome"
            name="nome"
            class="form-control {{ $errors->has('nome') ? 'is-invalid' : '' }}"
            value="{{ old('nome', $paciente->nome ?? '') }}"
        >
        @error('nome')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="telefone">Telefone <span class="required">*</span></label>
        <input
            type="text"
            id="telefone"
            name="telefone"
            class="form-control {{ $errors->has('telefone') ? 'is-invalid' : '' }}"
            maxlength="20"
            placeholder="(11) 99999-9999"
            value="{{ old('telefone', $paciente->telefone ?? '') }}"
        >
        @error('telefone')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="data_nascimento">Data de nascimento <span class="required">*</span></label>
        <input
            type="date"
            id="data_nascimento"
            name="data_nascimento"
            class="form-control {{ $errors->has('data_nascimento') ? 'is-invalid' : '' }}"
            value="{{ old('data_nascimento', isset($paciente) ? $paciente->data_nascimento->format('Y-m-d') : '') }}"
        >
        @error('data_nascimento')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<script>
(function () {
    const cpf = document.getElementById('cpf');
    const telefone = document.getElementById('telefone');

    if (cpf) {
        cpf.addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '').slice(0, 11);
            if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{0,3})/, '$1.$2');
            this.value = v;
        });
    }

    if (telefone) {
        telefone.addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '').slice(0, 11);
            if (v.length > 10) v = v.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
            else if (v.length > 6) v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
            else if (v.length > 2) v = v.replace(/(\d{2})(\d{0,5})/, '($1) $2');
            else if (v.length > 0) v = v.replace(/(\d{0,2})/, '($1');
            this.value = v;
        });
    }
}());
</script>
