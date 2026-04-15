@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="page-title">Dashboard</h1>

<p style="color:#718096; margin-bottom:2rem;">
    Bem-vindo, <strong>{{ Auth::user()->nome }}</strong>.
</p>

@if(Auth::user()->isMedico())
    @php $medico = Auth::user()->medico; @endphp
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1.5rem; margin-bottom:2rem;">
        <div style="background:#fff; border-radius:8px; padding:1.5rem; border-left:4px solid #2b6cb0; box-shadow:0 1px 4px rgba(0,0,0,.08);">
            <div style="font-size:.75rem; font-weight:700; color:#718096; text-transform:uppercase; letter-spacing:.5px; margin-bottom:.5rem;">Médico</div>
            <div style="font-size:1.1rem; font-weight:700; color:#1a365d;">{{ $medico->nome }}</div>
            <div style="font-size:.875rem; color:#718096; margin-top:.25rem;">CRM: {{ $medico->crm }}</div>
        </div>

        <div style="background:#fff; border-radius:8px; padding:1.5rem; border-left:4px solid #38a169; box-shadow:0 1px 4px rgba(0,0,0,.08);">
            <div style="font-size:.75rem; font-weight:700; color:#718096; text-transform:uppercase; letter-spacing:.5px; margin-bottom:.5rem;">Total de Consultas</div>
            <div style="font-size:2rem; font-weight:700; color:#276749;">{{ $medico->consultas()->count() }}</div>
        </div>
    </div>

    <a href="{{ route('consultas.create') }}" style="
        display:inline-block;
        background:#2b6cb0;
        color:#fff;
        padding:.75rem 1.75rem;
        border-radius:6px;
        text-decoration:none;
        font-weight:600;
        font-size:.95rem;
        transition:background .2s;
    ">+ Incluir Nova Consulta</a>

@elseif(Auth::user()->isAdmin())
    <p style="color:#4a5568;">Use o menu lateral para gerenciar médicos e funcionários.</p>

@elseif(Auth::user()->isAtendente())
    <p style="color:#4a5568;">Use o menu lateral para gerenciar pacientes e médicos.</p>

@endif
@endsection
