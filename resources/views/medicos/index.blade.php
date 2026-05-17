@extends('layouts.app')

@section('title', 'Médicos')

@section('styles')
.table-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.08);
    overflow: hidden;
}
.table-toolbar {
    padding: 1rem 1.4rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
}
.table-toolbar span { font-size: .875rem; color: #718096; }
.btn-new {
    padding: .5rem 1.2rem;
    background: #2b6cb0;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: .875rem;
    font-weight: 600;
}
.btn-new:hover { background: #1a365d; }
table { width: 100%; border-collapse: collapse; font-size: .875rem; }
thead tr { background: #f7fafc; border-bottom: 2px solid #e2e8f0; }
th {
    padding: .75rem 1.1rem;
    text-align: left;
    font-size: .72rem;
    font-weight: 700;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .5px;
}
td { padding: .85rem 1.1rem; color: #2d3748; border-bottom: 1px solid #f0f4f8; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: #f7fafc; }
.td-link { color: #2b6cb0; text-decoration: none; font-weight: 600; }
.td-link:hover { text-decoration: underline; }
.status-badge {
    display: inline-block;
    padding: .2rem .7rem;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
}
.status-ativo { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
.status-inativo { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
.empty-state { text-align: center; padding: 3rem 1rem; color: #a0aec0; }
.actions { display: flex; gap: .75rem; align-items: center; flex-wrap: wrap; }
@media (max-width: 760px) {
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }
    tr { border-bottom: 1px solid #e2e8f0; padding: .75rem 0; }
    td { border-bottom: none; padding: .35rem 1.1rem; }
}
@endsection

@section('content')
<h1 class="page-title">Médicos</h1>

<div class="table-card">
    <div class="table-toolbar">
        <span>{{ $medicos->count() }} médico(s) cadastrado(s)</span>
        <a href="{{ route('medicos.create') }}" class="btn-new">+ Incluir Médico</a>
    </div>

    @if($medicos->isEmpty())
        <div class="empty-state">
            <div style="font-size:2.5rem;">&#128203;</div>
            <p>Nenhum médico cadastrado ainda.</p>
            <a href="{{ route('medicos.create') }}" class="td-link">Incluir o primeiro médico</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CRM</th>
                    <th>CPF</th>
                    <th>E-mail</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicos as $medico)
                <tr>
                    <td>{{ $medico->nome }}</td>
                    <td>{{ $medico->crm }}</td>
                    <td>{{ $medico->cpf }}</td>
                    <td>{{ $medico->usuario->email }}</td>
                    <td>
                        @if($medico->usuario->ativo)
                            <span class="status-badge status-ativo">Ativo</span>
                        @else
                            <span class="status-badge status-inativo">Inativo</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('medicos.show', $medico) }}" class="td-link">Detalhes</a>
                            <a href="{{ route('medicos.edit', $medico) }}" class="td-link">Editar</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
