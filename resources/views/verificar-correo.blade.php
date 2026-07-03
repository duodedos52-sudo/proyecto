<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verificar correo · {{ config('app.name') }}</title>
    <script>document.documentElement.setAttribute('data-tema', localStorage.getItem('pos-tema') || 'oscuro');</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-shell">
    <div class="auth-hero">
        <div class="stripe"></div>
        <h2>Verifica tu<br>correo electrónico.</h2>
        <p>Te enviamos un código de 6 dígitos a <b>{{ $usuario->email }}</b>. Ingrésalo para
        activar tu cuenta. El código es válido por 15 minutos.</p>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="brandmark">
                <span class="logo"></span>
                <b>POS Extra</b>
            </div>
            <h1>Ingresa tu código</h1>
            <p class="lead">Revisa tu correo (o el registro de pruebas si el correo está en modo de prueba)</p>

            @if (session('error'))
                <div class="alert alert-error"><x-icono n="alerta" />{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error"><x-icono n="alerta" />{{ $errors->first() }}</div>
            @endif
            @if (session('exito'))
                <div class="alert alert-success"><x-icono n="check" />{{ session('exito') }}</div>
            @endif

            <form method="POST" action="{{ route('verificar-correo.confirmar') }}">
                @csrf
                <div class="field">
                    <label for="codigo">Código de 6 dígitos</label>
                    <input type="text" id="codigo" name="codigo" maxlength="6" inputmode="numeric"
                           style="font-family:Consolas,monospace;font-size:22px;letter-spacing:.3em;text-align:center;" autofocus required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Verificar</button>
            </form>

            <form method="POST" action="{{ route('verificar-correo.reenviar') }}" class="mt">
                @csrf
                <button type="submit" class="btn btn-ghost btn-block">Reenviar código</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
