<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-bg">
    <div class="auth-card">
        <div class="logo-xl">◧</div>
        <h1>Bienvenido</h1>
        <p class="lead">Inicia sesión para entrar al punto de venta</p>

        @if ($errors->any())
            <div class="alert alert-error">⚠ {{ $errors->first() }}</div>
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
            <label class="flex gap" style="font-size:13.5px;color:var(--ink-soft);margin-bottom:18px;">
                <input type="checkbox" name="remember" style="width:auto;"> Mantener sesión iniciada
            </label>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Entrar</button>
        </form>

        <div class="demo-note">
            Acceso de prueba · <b>admin@pos.com</b> / <b>password</b>
        </div>
    </div>
</div>
</body>
</html>
