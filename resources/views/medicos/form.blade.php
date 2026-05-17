<div class="section-title">Dados do médico</div>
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
            value="{{ old('cpf', $medico->cpf ?? '') }}"
            autocomplete="off"
        >
        @error('cpf')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="crm">CRM <span class="required">*</span></label>
        <input
            type="text"
            id="crm"
            name="crm"
            class="form-control {{ $errors->has('crm') ? 'is-invalid' : '' }}"
            maxlength="20"
            placeholder="CRM-SP-12345"
            value="{{ old('crm', $medico->crm ?? '') }}"
        >
        @error('crm')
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
            value="{{ old('nome', $medico->nome ?? '') }}"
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
            value="{{ old('telefone', $medico->telefone ?? '') }}"
        >
        @error('telefone')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="field-grid cols-1" style="margin-top:1rem;">
    <div class="form-group">
        <label class="form-label" for="endereco">Endereço residencial <span class="required">*</span></label>
        <input
            type="text"
            id="endereco"
            name="endereco"
            class="form-control {{ $errors->has('endereco') ? 'is-invalid' : '' }}"
            value="{{ old('endereco', $medico->endereco ?? '') }}"
        >
        @error('endereco')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="section-title">Acesso ao sistema</div>
<div class="field-grid">
    <div class="form-group">
        <label class="form-label" for="email">E-mail / login <span class="required">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
            value="{{ old('email', $medico->usuario->email ?? '') }}"
        >
        @error('email')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <input type="hidden" name="ativo" value="0">
        <label class="form-label">Status</label>
        <label class="checkbox-row">
            <input
                type="checkbox"
                name="ativo"
                value="1"
                {{ old('ativo', isset($medico) ? ($medico->usuario->ativo ? '1' : '0') : '1') == '1' ? 'checked' : '' }}
            >
            Usuário ativo
        </label>
    </div>

    <div class="form-group">
        <label class="form-label" for="senha">
            Senha
            @if(! isset($medico))
                <span class="required">*</span>
            @endif
        </label>
        <input
            type="password"
            id="senha"
            name="senha"
            class="form-control {{ $errors->has('senha') ? 'is-invalid' : '' }}"
            autocomplete="new-password"
        >
        @if(isset($medico))
            <span style="font-size:.78rem; color:#718096;">Preencha apenas se desejar alterar a senha.</span>
        @endif
        @error('senha')
            <span class="error-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="senha_confirmation">
            Confirmar senha
            @if(! isset($medico))
                <span class="required">*</span>
            @endif
        </label>
        <input
            type="password"
            id="senha_confirmation"
            name="senha_confirmation"
            class="form-control"
            autocomplete="new-password"
        >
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
