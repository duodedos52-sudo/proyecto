<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-shell">
    <div class="auth-hero">
        <div class="stripe"></div>
        <h2>Crea tu<br>cuenta.</h2>
        <p>Registra tu correo para llevar tu saldo, tu tarjeta de crédito y el historial
        de tus compras. Te enviaremos un código de 6 dígitos para verificar tu correo.</p>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="brandmark">
                <span class="logo"></span>
                <b>POS Extra</b>
            </div>
            <h1>Crear cuenta</h1>
            <p class="lead">Regístrate para empezar a usar tu saldo</p>

            @if ($errors->any())
                <div class="alert alert-error"><x-icono n="alerta" />{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('registro.guardar') }}">
                @csrf
                <div class="field">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" autofocus required>
                </div>
                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="field">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" placeholder="Mínimo 6 caracteres" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Crear cuenta</button>
            </form>

            <div class="demo-note">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
