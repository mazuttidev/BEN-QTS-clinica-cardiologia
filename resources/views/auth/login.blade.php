<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Clínica Cardiológica</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1a365d 0%, #2b6cb0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 1rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
            color: #fff;
        }
        .login-header .icon {
            font-size: 2.5rem;
            display: block;
            margin-bottom: .5rem;
        }
        .login-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .login-header p {
            font-size: .875rem;
            color: #bee3f8;
            margin-top: .25rem;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,.25);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }
        label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: .35rem;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: .7rem .9rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 6px;
            font-size: .95rem;
            color: #2d3748;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        input:focus {
            border-color: #3182ce;
            box-shadow: 0 0 0 3px rgba(49,130,206,.15);
        }
        input.is-invalid {
            border-color: #e53e3e;
        }

        .error-msg {
            color: #c53030;
            font-size: .8rem;
            margin-top: .35rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }
        .form-check input { width: auto; }
        .form-check label {
            font-size: .85rem;
            font-weight: 400;
            color: #718096;
            text-transform: none;
            letter-spacing: 0;
            margin: 0;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            padding: .8rem;
            background: #2b6cb0;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-login:hover { background: #1a365d; }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            border-left: 4px solid #e53e3e;
            color: #c53030;
            padding: .75rem 1rem;
            border-radius: 6px;
            font-size: .875rem;
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-header">
        <span class="icon">&#10084;</span>
        <h1>Clínica Cardiológica</h1>
        <p>Sistema de Gestão de Consultas</p>
    </div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    autofocus
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    autocomplete="current-password"
                    class="{{ $errors->has('senha') ? 'is-invalid' : '' }}"
                    required
                >
            </div>

            <div class="form-check">
                <input type="checkbox" id="lembrar" name="lembrar">
                <label for="lembrar">Manter conectado</label>
            </div>

            <button type="submit" class="btn-login">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>
