<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-shell">
    <div class="auth-hero">
        <div class="stripe"></div>
        <h2>Control total de tu<br>punto de venta.</h2>
        <p>Inventario, ventas y existencias en un solo lugar. Acceso restringido únicamente a usuarios autorizados.</p>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="brandmark">
                <span class="logo"></span>
                <b>POS Extra</b>
            </div>
            <h1>Iniciar sesión</h1>
            <p class="lead">Ingresa tus credenciales para continuar</p>

            @if ($errors->any())
                <div class="alert alert-error"><x-icono n="alerta" />{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="tu@correo.com" autofocus required>
                </div>
                <div class="field">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <label class="flex gap" style="font-size:12.5px;color:var(--texto-suave);margin-bottom:18px;">
                    <input type="checkbox" name="recordar" style="width:auto;"> Mantener sesión iniciada
                </label>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Entrar</button>
            </form>

            <div class="demo-note">
                Acceso de prueba (staff) · <b>admin@pos.com</b> / <b>password</b>
            </div>
            <div class="demo-note mt">
                ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a> aquí.
            </div>
        </div>
    </div>
</div>
</body>
</html>
