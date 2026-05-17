<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Clínica Cardiológica')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f0f4f8;
            color: #2d3748;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: #1a365d;
            color: #fff;
            padding: 0 2rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0,0,0,.25);
        }
        .navbar-brand {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: .5px;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .navbar-brand span { color: #90cdf4; }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            font-size: .875rem;
        }
        .navbar-user {
            color: #bee3f8;
        }
        .navbar-perfil {
            background: #2b6cb0;
            color: #fff;
            padding: .2rem .6rem;
            border-radius: 4px;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .btn-logout {
            background: transparent;
            border: 1px solid #4a90d9;
            color: #90cdf4;
            padding: .3rem .75rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: .8rem;
            transition: background .2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,.1); }

        /* ── Layout ── */
        .wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        .sidebar {
            width: 220px;
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding: 1.5rem 0;
            flex-shrink: 0;
        }
        .sidebar-section {
            padding: .4rem 1.2rem;
            font-size: .7rem;
            font-weight: 700;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-top: .75rem;
        }
        .sidebar a {
            display: block;
            padding: .55rem 1.4rem;
            color: #4a5568;
            text-decoration: none;
            font-size: .875rem;
            border-left: 3px solid transparent;
            transition: all .15s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #ebf8ff;
            color: #2b6cb0;
            border-left-color: #2b6cb0;
        }

        /* ── Main content ── */
        .main {
            flex: 1;
            padding: 2rem;
            max-width: 960px;
        }
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a365d;
            margin-bottom: 1.5rem;
            padding-bottom: .75rem;
            border-bottom: 2px solid #bee3f8;
        }

        /* ── Alerts ── */
        .alert {
            padding: .85rem 1.1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
            font-size: .9rem;
            border-left: 4px solid;
        }
        .alert-success { background: #f0fff4; border-color: #38a169; color: #276749; }
        .alert-error   { background: #fff5f5; border-color: #e53e3e; color: #c53030; }
        .alert-info    { background: #ebf8ff; border-color: #3182ce; color: #2c5282; }

        @yield('styles')
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        &#10084; <span>Clínica</span>&nbsp;Cardiológica
    </div>
    @auth
    <div class="navbar-right">
        <span class="navbar-user">{{ Auth::user()->nome }}</span>
        <span class="navbar-perfil">{{ Auth::user()->perfil }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sair</button>
        </form>
    </div>
    @endauth
</nav>

<div class="wrapper">
    @auth
    <aside class="sidebar">
        <div class="sidebar-section">Menu</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        @if(Auth::user()->isMedico())
            <div class="sidebar-section">Consultas</div>
            <a href="{{ route('consultas.create') }}" class="{{ request()->routeIs('consultas.create') ? 'active' : '' }}">
                Incluir Consulta
            </a>
            <a href="{{ route('consultas.index') }}" class="{{ request()->routeIs('consultas.index') ? 'active' : '' }}">
                Minhas Consultas
            </a>
        @endif

        @if(Auth::user()->isAtendente())
            <div class="sidebar-section">Cadastros</div>
            <a href="{{ route('pacientes.index') }}" class="{{ request()->routeIs('pacientes.*') ? 'active' : '' }}">
                Pacientes
            </a>
            <a href="{{ route('medicos.index') }}" class="{{ request()->routeIs('medicos.*') ? 'active' : '' }}">
                Médicos
            </a>
        @endif

        @if(Auth::user()->isAdmin())
            <div class="sidebar-section">Cadastros</div>
            <a href="{{ route('funcionarios.index') }}" class="{{ request()->routeIs('funcionarios.*') ? 'active' : '' }}">
                Funcionários
            </a>
        @endif
    </aside>
    @endauth

    <main class="main">
        @if(session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif
        @if(session('erro'))
            <div class="alert alert-error">{{ session('erro') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>
