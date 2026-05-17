@extends('layouts.app')

@section('title', 'Minhas Consultas')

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
.table-toolbar span {
    font-size: .875rem;
    color: #718096;
}
.btn-new {
    padding: .5rem 1.2rem;
    background: #2b6cb0;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: .875rem;
    font-weight: 600;
    transition: background .2s;
    white-space: nowrap;
}
.btn-new:hover { background: #1a365d; }

table {
    width: 100%;
    border-collapse: collapse;
    font-size: .875rem;
}
thead tr {
    background: #f7fafc;
    border-bottom: 2px solid #e2e8f0;
}
th {
    padding: .75rem 1.1rem;
    text-align: left;
    font-size: .72rem;
    font-weight: 700;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}
td {
    padding: .85rem 1.1rem;
    color: #2d3748;
    border-bottom: 1px solid #f0f4f8;
}
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: #f7fafc; }

.td-code {
    font-family: monospace;
    font-size: .82rem;
    color: #4a5568;
}
.td-link {
    color: #2b6cb0;
    text-decoration: none;
    font-weight: 600;
}
.td-link:hover { text-decoration: underline; }

.status-badge {
    display: inline-block;
    padding: .2rem .7rem;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .3px;
}
.status-pendente  { background: #fffaf0; color: #c05621; border: 1px solid #fbd38d; }
.status-pago      { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
.status-cancelado { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #a0aec0;
}
.empty-state p { margin-top: .5rem; font-size: .9rem; }
@endsection

@section('content')
<h1 class="page-title">Minhas Consultas</h1>

<div class="table-card">
    <div class="table-toolbar">
        <span>{{ $consultas->count() }} consulta(s) registrada(s)</span>
        <a href="{{ route('consultas.create') }}" class="btn-new">+ Incluir Consulta</a>
    </div>

    @if($consultas->isEmpty())
        <div class="empty-state">
            <div style="font-size:2.5rem;">&#128203;</div>
            <p>Nenhuma consulta registrada ainda.</p>
            <a href="{{ route('consultas.create') }}" style="color:#2b6cb0; font-weight:600;">Incluir a primeira consulta</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Data / Horário</th>
                    <th>Paciente</th>
                    <th>Pagamento</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultas as $consulta)
                <tr>
                    <td class="td-code">{{ $consulta->codigo_unico }}</td>
                    <td>
                        {{ $consulta->data_horario->format('d/m/Y') }}<br>
                        <span style="color:#718096; font-size:.8rem;">{{ $consulta->data_horario->format('H:i') }}</span>
                    </td>
                    <td>{{ $consulta->paciente->nome }}</td>
                    <td>
                        <span class="status-badge status-{{ $consulta->status_pagamento }}">
                            {{ $consulta->status_pagamento === 'pendente' ? 'Em aberto' : ucfirst($consulta->status_pagamento) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('consultas.show', $consulta->id_consulta) }}" class="td-link">Ver detalhes</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
