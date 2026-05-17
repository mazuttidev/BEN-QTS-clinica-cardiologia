@extends('layouts.app')

@section('title', 'Médico')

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
}
.detail-card-header h2 {
    font-size: .9rem;
    font-weight: 700;
    color: #4a5568;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.detail-card-body { padding: 1.25rem 1.4rem; }
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem; }
@media (max-width: 580px) { .detail-grid { grid-template-columns: 1fr; } }
.detail-field { display: flex; flex-direction: column; gap: .2rem; }
.detail-label {
    font-size: .73rem;
    font-weight: 700;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.detail-value { font-size: .95rem; color: #2d3748; }
.status-badge {
    display: inline-block;
    padding: .2rem .7rem;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    width: fit-content;
}
.status-ativo { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
.status-inativo { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
.actions { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
.btn-primary, .btn-secondary, .btn-danger {
    padding: .6rem 1.4rem;
    border-radius: 6px;
    font-size: .875rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
}
.btn-primary { background: #2b6cb0; color: #fff; }
.btn-primary:hover { background: #1a365d; }
.btn-secondary { background: #fff; color: #4a5568; border: 1px solid #e2e8f0; }
.btn-danger { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
@endsection

@section('content')
<h1 class="page-title">Detalhes do Médico</h1>

<div class="detail-card">
    <div class="detail-card-header">
        <h2>Dados do Médico</h2>
    </div>
    <div class="detail-card-body">
        <div class="detail-grid">
            <div class="detail-field">
                <span class="detail-label">Nome</span>
                <span class="detail-value">{{ $medico->nome }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">CRM</span>
                <span class="detail-value">{{ $medico->crm }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">CPF</span>
                <span class="detail-value">{{ $medico->cpf }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">Telefone</span>
                <span class="detail-value">{{ $medico->telefone }}</span>
            </div>
            <div class="detail-field" style="grid-column:1/-1;">
                <span class="detail-label">Endereço residencial</span>
                <span class="detail-value">{{ $medico->endereco }}</span>
            </div>
        </div>
    </div>
</div>

<div class="detail-card">
    <div class="detail-card-header">
        <h2>Acesso ao Sistema</h2>
    </div>
    <div class="detail-card-body">
        <div class="detail-grid">
            <div class="detail-field">
                <span class="detail-label">E-mail / login</span>
                <span class="detail-value">{{ $medico->usuario->email }}</span>
            </div>
            <div class="detail-field">
                <span class="detail-label">Status</span>
                @if($medico->usuario->ativo)
                    <span class="status-badge status-ativo">Ativo</span>
                @else
                    <span class="status-badge status-inativo">Inativo</span>
                @endif
            </div>
            <div class="detail-field">
                <span class="detail-label">Consultas vinculadas</span>
                <span class="detail-value">{{ $medico->consultas_count }}</span>
            </div>
        </div>
    </div>
</div>

<div class="actions">
    <a href="{{ route('medicos.edit', $medico) }}" class="btn-primary">Editar</a>
    <a href="{{ route('medicos.index') }}" class="btn-secondary">Voltar</a>
    <form method="POST" action="{{ route('medicos.destroy', $medico) }}" onsubmit="return confirm('Deseja excluir este médico?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">Excluir</button>
    </form>
</div>
@endsection
