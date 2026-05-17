@extends('layouts.app')

@section('title', 'Pacientes')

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
.empty-state { text-align: center; padding: 3rem 1rem; color: #a0aec0; }
.actions { display: flex; gap: .75rem; align-items: center; flex-wrap: wrap; }
@media (max-width: 720px) {
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }
    tr { border-bottom: 1px solid #e2e8f0; padding: .75rem 0; }
    td { border-bottom: none; padding: .35rem 1.1rem; }
}
@endsection

@section('content')
<h1 class="page-title">Pacientes</h1>

<div class="table-card">
    <div class="table-toolbar">
        <span>{{ $pacientes->count() }} paciente(s) cadastrado(s)</span>
        <a href="{{ route('pacientes.create') }}" class="btn-new">+ Incluir Paciente</a>
    </div>

    @if($pacientes->isEmpty())
        <div class="empty-state">
            <div style="font-size:2.5rem;">&#128203;</div>
            <p>Nenhum paciente cadastrado ainda.</p>
            <a href="{{ route('pacientes.create') }}" class="td-link">Incluir o primeiro paciente</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>Data de nascimento</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($pacientes as $paciente)
                <tr>
                    <td>{{ $paciente->nome }}</td>
                    <td>{{ $paciente->cpf }}</td>
                    <td>{{ $paciente->telefone }}</td>
                    <td>{{ $paciente->data_nascimento->format('d/m/Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('pacientes.show', $paciente) }}" class="td-link">Detalhes</a>
                            <a href="{{ route('pacientes.edit', $paciente) }}" class="td-link">Editar</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
