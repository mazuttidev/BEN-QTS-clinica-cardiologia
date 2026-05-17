@extends('layouts.app')

@section('title', 'Consulta ' . $consulta->codigo_unico)

@section('styles')
.detail-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.08);
    margin-bottom: 1.25rem;
    overflow: hidden;
}
.detail-card-header {
    padding: .9rem 1.4rem;
    background: #f7fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.detail-card-header h2 {
    font-size: .9rem;
    font-weight: 700;
    color: #4a5568;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.detail-card-body {
    padding: 1.25rem 1.4rem;
}
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.1rem;
}
@media (max-width: 580px) { .detail-grid { grid-template-columns: 1fr; } }
.detail-field { display: flex; flex-direction: column; gap: .2rem; }
.detail-label {
    font-size: .73rem;
    font-weight: 700;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.detail-value {
    font-size: .95rem;
    color: #2d3748;
}
.detail-value.text-block {
    background: #f7fafc;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    padding: .65rem .85rem;
    white-space: pre-wrap;
    line-height: 1.55;
}
.header-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.header-top .code-block {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.code-block .code-label {
    font-size: .7rem;
    font-weight: 700;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.code-block .code-value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a365d;
    font-family: monospace;
    letter-spacing: .5px;
    margin-top: .2rem;
}
.code-block .date-value {
    font-size: .85rem;
    color: #718096;
    margin-top: .25rem;
}
.status-badge {
    display: inline-block;
    padding: .3rem .9rem;
    border-radius: 20px;
    font-size: .8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.status-pendente  { background: #fffaf0; color: #c05621; border: 1px solid #fbd38d; }
.status-pago      { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
.status-cancelado { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }

.vital-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem;
}
.vital-card {
    background: #ebf8ff;
    border: 1px solid #bee3f8;
    border-radius: 7px;
    padding: .85rem 1rem;
    text-align: center;
}
.vital-card .vital-number {
    font-size: 1.6rem;
    font-weight: 700;
    color: #2b6cb0;
}
.vital-card .vital-unit {
    font-size: .8rem;
    color: #4a5568;
    margin-left: .2rem;
}
.vital-card .vital-label {
    font-size: .75rem;
    color: #718096;
    margin-top: .2rem;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: .4px;
}

.actions {
    display: flex;
    gap: 1rem;
    align-items: center;
    margin-top: 1rem;
}
.btn-primary {
    padding: .6rem 1.4rem;
    background: #2b6cb0;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: .875rem;
    font-weight: 600;
    transition: background .2s;
}
.btn-primary:hover { background: #1a365d; }
.btn-secondary {
    padding: .6rem 1.4rem;
    background: #fff;
    color: #4a5568;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    text-decoration: none;
    font-size: .875rem;
    font-weight: 600;
    transition: background .2s;
}
.btn-secondary:hover { background: #f7fafc; }
@endsection

@section('content')
<h1 class="page-title">Detalhes da Consulta</h1>

{{-- ── Cabeçalho: código + status ─────────────────────────────── --}}
<div class="header-top">
    <div class="code-block">
        <div class="code-label">Código da Consulta</div>
        <div class="code-value">{{ $consulta->codigo_unico }}</div>
        <div class="date-value">{{ $consulta->data_horario->format('d/m/Y') }} às {{ $consulta->data_horario->format('H:i') }}</div>
    </div>
    <div style="display:flex; flex-direction:column; align-items:flex-end; gap:.5rem;">
        <span style="font-size:.7rem; font-weight:700; color:#718096; text-transform:uppercase; letter-spacing:.5px;">Pagamento</span>
        <span class="status-badge status-{{ $consulta->status_pagamento }}">
            {{ $consulta->status_pagamento === 'pendente' ? 'Em aberto' : ucfirst($consulta->status_pagamento) }}
        </span>
    </div>
</div>

{{-- ── Partes envolvidas ───────────────────────────────────────── --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h2>Partes Envolvidas</h2>
    </div>
    <div class="detail-card-body">
        <div class="detail-grid">
            <div class="detail-field">
                <span class="detail-label">Paciente</span>
                <span class="detail-value">{{ $consulta->paciente->nome }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">CPF do Paciente</span>
                <span class="detail-value">{{ $consulta->paciente->cpf }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">Médico</span>
                <span class="detail-value">{{ $consulta->medico->nome }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">CPF do Médico</span>
                <span class="detail-value">{{ $consulta->medico->cpf }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">CRM</span>
                <span class="detail-value">{{ $consulta->medico->crm }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ── Sinais vitais ───────────────────────────────────────────── --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h2>Sinais Vitais</h2>
    </div>
    <div class="detail-card-body">
        <div class="vital-grid">
            <div class="vital-card">
                <div>
                    <span class="vital-number">{{ number_format($consulta->temperatura, 1) }}</span>
                    <span class="vital-unit">°C</span>
                </div>
                <div class="vital-label">Temperatura</div>
            </div>
            <div class="vital-card">
                <div>
                    <span class="vital-number">{{ number_format($consulta->peso, 1) }}</span>
                    <span class="vital-unit">kg</span>
                </div>
                <div class="vital-label">Peso</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Dados clínicos ──────────────────────────────────────────── --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h2>Dados Clínicos</h2>
    </div>
    <div class="detail-card-body" style="display:flex; flex-direction:column; gap:1.1rem;">
        <div class="detail-field">
            <span class="detail-label">Descrição dos Sintomas</span>
            <span class="detail-value text-block">{{ $consulta->descricao_sintomas }}</span>
        </div>
        <div class="detail-field">
            <span class="detail-label">Diagnóstico</span>
            <span class="detail-value text-block">{{ $consulta->diagnostico }}</span>
        </div>
        @if($consulta->tratamento_sugerido)
        <div class="detail-field">
            <span class="detail-label">Tratamento Sugerido</span>
            <span class="detail-value text-block">{{ $consulta->tratamento_sugerido }}</span>
        </div>
        @endif
    </div>
</div>

{{-- ── Ações ───────────────────────────────────────────────────── --}}
<div class="actions">
    <a href="{{ route('consultas.create') }}" class="btn-primary">+ Nova Consulta</a>
    <a href="{{ route('consultas.index') }}" class="btn-secondary">Minhas Consultas</a>
</div>

@endsection
