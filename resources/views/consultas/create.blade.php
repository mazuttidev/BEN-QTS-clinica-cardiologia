@extends('layouts.app')

@section('title', 'Incluir Consulta')

@section('styles')
.form-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.08);
    margin-bottom: 1.5rem;
}
.form-card-header {
    padding: .9rem 1.4rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: .6rem;
}
.form-card-header .step-badge {
    background: #2b6cb0;
    color: #fff;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .75rem;
    font-weight: 700;
    flex-shrink: 0;
}
.form-card-header .step-badge.done {
    background: #38a169;
}
.form-card-header h2 {
    font-size: 1rem;
    font-weight: 600;
    color: #2d3748;
}
.form-card-body {
    padding: 1.4rem;
}

.field-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.field-grid.cols-3 {
    grid-template-columns: 1fr 1fr 1fr;
}
.field-grid.cols-1 {
    grid-template-columns: 1fr;
}
@media (max-width: 600px) {
    .field-grid, .field-grid.cols-3 { grid-template-columns: 1fr; }
}

.form-group { display: flex; flex-direction: column; gap: .3rem; }
.form-label {
    font-size: .78rem;
    font-weight: 600;
    color: #4a5568;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.form-label .required { color: #e53e3e; margin-left: 2px; }
.form-control {
    padding: .6rem .85rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 6px;
    font-size: .925rem;
    color: #2d3748;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
    width: 100%;
}
.form-control:focus {
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49,130,206,.15);
}
.form-control.is-invalid { border-color: #e53e3e; }
.form-control[readonly] {
    background: #f7fafc;
    color: #718096;
    cursor: default;
}
.error-feedback {
    font-size: .78rem;
    color: #c53030;
}

.cpf-row {
    display: flex;
    gap: .75rem;
    align-items: flex-end;
}
.cpf-row .form-control { flex: 1; }
.btn-buscar {
    padding: .6rem 1.25rem;
    background: #2b6cb0;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background .2s;
    flex-shrink: 0;
}
.btn-buscar:hover { background: #1a365d; }
.btn-buscar:disabled { background: #a0aec0; cursor: not-allowed; }

.patient-found {
    display: flex;
    align-items: center;
    gap: .6rem;
    background: #f0fff4;
    border: 1px solid #9ae6b4;
    border-radius: 6px;
    padding: .65rem 1rem;
    margin-top: .75rem;
    font-size: .9rem;
    color: #276749;
}
.patient-found .check { font-size: 1.1rem; }

.cpf-error {
    background: #fff5f5;
    border: 1px solid #feb2b2;
    border-radius: 6px;
    padding: .65rem 1rem;
    margin-top: .75rem;
    font-size: .875rem;
    color: #c53030;
}

.form-section {
    opacity: .4;
    pointer-events: none;
    transition: opacity .3s;
}
.form-section.active {
    opacity: 1;
    pointer-events: auto;
}

.btn-salvar {
    padding: .75rem 2rem;
    background: #276749;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
}
.btn-salvar:hover { background: #1c4532; }
.btn-salvar:disabled { background: #a0aec0; cursor: not-allowed; }

.info-row {
    display: flex;
    flex-direction: column;
    gap: .2rem;
}
.info-row .info-label {
    font-size: .75rem;
    font-weight: 600;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.info-row .info-value {
    font-size: .95rem;
    color: #2d3748;
    font-weight: 500;
}
@endsection

@section('content')
<h1 class="page-title">Incluir Consulta</h1>

@if($errors->any())
    <div class="alert alert-error">
        <strong>Corrija os erros abaixo:</strong>
        <ul style="margin:.4rem 0 0 1.2rem;">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('consultas.store') }}" id="form-consulta">
@csrf

{{-- ── PASSO 1: Identificação ─────────────────────────────────── --}}
<div class="form-card">
    <div class="form-card-header">
        <span class="step-badge" id="badge-1">1</span>
        <h2>Identificação do Paciente</h2>
    </div>
    <div class="form-card-body">
        {{-- Busca por CPF --}}
        <div class="form-group" style="max-width:380px; margin-bottom:1rem;">
            <label class="form-label" for="cpf_busca">CPF do Paciente <span class="required">*</span></label>
            <div class="cpf-row">
                <input
                    type="text"
                    id="cpf_busca"
                    class="form-control"
                    placeholder="000.000.000-00"
                    maxlength="14"
                    autocomplete="off"
                >
                <button type="button" class="btn-buscar" id="btn-buscar">Buscar</button>
            </div>
            <div id="cpf-feedback"></div>
        </div>

        {{-- Hidden: id_paciente para submissão --}}
        <input type="hidden" name="id_paciente" id="id_paciente" value="{{ old('id_paciente') }}">

        {{-- Grid: paciente + médico --}}
        <div class="field-grid" style="margin-top:.5rem;">
            <div class="info-row">
                <span class="info-label">Paciente</span>
                <span class="info-value" id="nome-paciente">—</span>
            </div>
            <div></div>
            <div class="info-row">
                <span class="info-label">Médico Responsável</span>
                <span class="info-value">{{ $medico->nome }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">CPF do Médico</span>
                <span class="info-value">{{ $medico->cpf }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">CRM</span>
                <span class="info-value">{{ $medico->crm }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ── PASSO 2: Dados Clínicos ────────────────────────────────── --}}
<div class="form-card form-section" id="secao-clinica">
    <div class="form-card-header">
        <span class="step-badge" id="badge-2">2</span>
        <h2>Dados Clínicos</h2>
    </div>
    <div class="form-card-body">

        <div class="field-grid cols-3" style="margin-bottom:1rem;">
            <div class="form-group" style="grid-column:1/3;">
                <label class="form-label" for="descricao_sintomas">Descrição dos Sintomas <span class="required">*</span></label>
                <textarea
                    id="descricao_sintomas"
                    name="descricao_sintomas"
                    rows="3"
                    class="form-control {{ $errors->has('descricao_sintomas') ? 'is-invalid' : '' }}"
                    placeholder="Descreva os sintomas relatados pelo paciente..."
                >{{ old('descricao_sintomas') }}</textarea>
                @error('descricao_sintomas')
                    <span class="error-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="temperatura">Temperatura (°C) <span class="required">*</span></label>
                <input
                    type="number"
                    id="temperatura"
                    name="temperatura"
                    step="0.1"
                    min="30"
                    max="45"
                    class="form-control {{ $errors->has('temperatura') ? 'is-invalid' : '' }}"
                    placeholder="36.5"
                    value="{{ old('temperatura') }}"
                >
                @error('temperatura')
                    <span class="error-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="peso">Peso (kg) <span class="required">*</span></label>
                <input
                    type="number"
                    id="peso"
                    name="peso"
                    step="0.1"
                    min="1"
                    max="500"
                    class="form-control {{ $errors->has('peso') ? 'is-invalid' : '' }}"
                    placeholder="70.0"
                    value="{{ old('peso') }}"
                >
                @error('peso')
                    <span class="error-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="field-grid cols-1" style="gap:.9rem;">
            <div class="form-group">
                <label class="form-label" for="diagnostico">Diagnóstico <span class="required">*</span></label>
                <textarea
                    id="diagnostico"
                    name="diagnostico"
                    rows="3"
                    class="form-control {{ $errors->has('diagnostico') ? 'is-invalid' : '' }}"
                    placeholder="Diagnóstico médico..."
                >{{ old('diagnostico') }}</textarea>
                @error('diagnostico')
                    <span class="error-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="tratamento_sugerido">Tratamento Sugerido</label>
                <textarea
                    id="tratamento_sugerido"
                    name="tratamento_sugerido"
                    rows="3"
                    class="form-control"
                    placeholder="Tratamento recomendado (opcional)..."
                >{{ old('tratamento_sugerido') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- ── Ações ───────────────────────────────────────────────────── --}}
<div style="display:flex; gap:1rem; align-items:center;">
    <button type="submit" class="btn-salvar" id="btn-salvar" disabled>Salvar Consulta</button>
    <a href="{{ route('consultas.index') }}" style="color:#718096; font-size:.875rem; text-decoration:none;">Cancelar</a>
</div>

</form>

<script>
(function () {
    const inputCpf   = document.getElementById('cpf_busca');
    const btnBuscar  = document.getElementById('btn-buscar');
    const feedback   = document.getElementById('cpf-feedback');
    const nomePac    = document.getElementById('nome-paciente');
    const idPaciente = document.getElementById('id_paciente');
    const secao      = document.getElementById('secao-clinica');
    const btnSalvar  = document.getElementById('btn-salvar');
    const badge1     = document.getElementById('badge-1');

    // Máscara CPF
    inputCpf.addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
        else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
        else if (v.length > 3) v = v.replace(/(\d{3})(\d{0,3})/, '$1.$2');
        this.value = v;
    });

    // Buscar paciente
    btnBuscar.addEventListener('click', function () {
        const cpf = inputCpf.value.trim();
        feedback.innerHTML = '';
        nomePac.textContent = '—';
        idPaciente.value = '';
        desativarFormulario();

        if (! /^\d{3}\.\d{3}\.\d{3}-\d{2}$/.test(cpf)) {
            feedback.innerHTML = '<div class="cpf-error">CPF inválido. Use o formato 000.000.000-00.</div>';
            return;
        }

        btnBuscar.disabled = true;
        btnBuscar.textContent = 'Buscando...';

        fetch('{{ route('consultas.buscarPaciente') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ cpf }),
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (ok) {
                feedback.innerHTML = `<div class="patient-found"><span class="check">&#10003;</span> Paciente encontrado: <strong>${data.nome}</strong></div>`;
                nomePac.textContent = data.nome;
                idPaciente.value    = data.id_paciente;
                ativarFormulario();
                badge1.textContent  = '✓';
                badge1.classList.add('done');
            } else {
                feedback.innerHTML = `<div class="cpf-error">${data.erro}</div>`;
            }
        })
        .catch(() => {
            feedback.innerHTML = '<div class="cpf-error">Erro ao buscar paciente. Tente novamente.</div>';
        })
        .finally(() => {
            btnBuscar.disabled = false;
            btnBuscar.textContent = 'Buscar';
        });
    });

    // Enter no campo CPF aciona busca
    inputCpf.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); btnBuscar.click(); }
    });

    function ativarFormulario() {
        secao.classList.add('active');
        btnSalvar.disabled = false;
    }
    function desativarFormulario() {
        secao.classList.remove('active');
        btnSalvar.disabled = true;
    }

    // Se houver erro de validação do servidor e id_paciente já preenchido
    @if(old('id_paciente'))
        idPaciente.value = '{{ old('id_paciente') }}';
        ativarFormulario();
    @endif
}());
</script>
@endsection
