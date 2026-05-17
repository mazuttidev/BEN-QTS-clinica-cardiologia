@extends('layouts.app')

@section('title', 'Editar Paciente')

@section('styles')
.form-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.08);
    padding: 1.4rem;
}
.field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
@media (max-width: 600px) { .field-grid { grid-template-columns: 1fr; } }
.form-group { display: flex; flex-direction: column; gap: .3rem; }
.form-label {
    font-size: .78rem;
    font-weight: 600;
    color: #4a5568;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.required { color: #e53e3e; }
.form-control {
    padding: .6rem .85rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 6px;
    font-size: .925rem;
    color: #2d3748;
    outline: none;
    width: 100%;
}
.form-control:focus { border-color: #3182ce; box-shadow: 0 0 0 3px rgba(49,130,206,.15); }
.form-control.is-invalid { border-color: #e53e3e; }
.error-feedback { font-size: .78rem; color: #c53030; }
.form-actions { display: flex; gap: 1rem; align-items: center; margin-top: 1.25rem; }
.btn-salvar {
    padding: .7rem 1.6rem;
    background: #276749;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: .95rem;
    font-weight: 600;
    cursor: pointer;
}
.btn-salvar:hover { background: #1c4532; }
.btn-cancelar { color: #718096; font-size: .875rem; text-decoration: none; }
@endsection

@section('content')
<h1 class="page-title">Editar Paciente</h1>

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

<form method="POST" action="{{ route('pacientes.update', $paciente) }}" class="form-card">
    @csrf
    @method('PUT')

    @include('pacientes.form')

    <div class="form-actions">
        <button type="submit" class="btn-salvar">Salvar Alterações</button>
        <a href="{{ route('pacientes.show', $paciente) }}" class="btn-cancelar">Cancelar</a>
    </div>
</form>
@endsection
