<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Mi cuenta') · {{ config('app.name') }}</title>
    <script>document.documentElement.setAttribute('data-tema', localStorage.getItem('pos-tema') || 'oscuro');</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="logo"></span>
            <span>POS Extra</span>
        </div>
        <div class="nav-scroll">
            <span class="nav-label">Mi cuenta</span>
            <a href="{{ route('clientes-portal.panel') }}" class="nav-item {{ request()->routeIs('clientes-portal.panel') ? 'active' : '' }}">
                <x-icono n="panel" /> Resumen
            </a>
            <a href="{{ route('clientes-portal.comprar') }}" class="nav-item {{ request()->routeIs('clientes-portal.comprar*') ? 'active' : '' }}">
                <x-icono n="venta" /> Comprar
            </a>
            <a href="{{ route('clientes-portal.historial') }}" class="nav-item {{ request()->routeIs('clientes-portal.historial') ? 'active' : '' }}">
                <x-icono n="recibo" /> Mis compras
            </a>
        </div>
        <div style="padding:0 20px 10px;">
            <button type="button" class="btn btn-ghost btn-block" onclick="alternarTema()" style="border-color:#2a2f3a;color:#c9cdd6;">
                <x-icono n="luna" />
                <span id="texto-tema">Modo oscuro</span>
            </button>
        </div>

        <div class="user-card">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->nombre ?? 'C', 0, 1)) }}</span>
            <div class="meta">
                <b>{{ auth()->user()->nombre }}</b>
                <span>{{ auth()->user()->email }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button class="btn btn-ghost btn-block" type="submit" style="border-color:#2a2f3a;color:#c9cdd6;">
                <x-icono n="salir" /> Cerrar sesión
            </button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('titulo', 'Mi cuenta')</h1>
                <div class="sub">@yield('subtitulo', '')</div>
            </div>
            <div>@yield('acciones')</div>
        </header>

        <div class="content">
            @if (session('exito'))
                <div class="alert alert-success"><x-icono n="check" />{{ session('exito') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error"><x-icono n="alerta" />{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error"><x-icono n="alerta" />{{ $errors->first() }}</div>
            @endif

            @yield('contenido')
        </div>
    </main>
</div>
<script>
    function alternarTema() {
        const actual = document.documentElement.getAttribute('data-tema');
        const nuevo = actual === 'claro' ? 'oscuro' : 'claro';
        document.documentElement.setAttribute('data-tema', nuevo);
        localStorage.setItem('pos-tema', nuevo);
        document.getElementById('texto-tema').textContent = nuevo === 'claro' ? 'Modo claro' : 'Modo oscuro';
    }
    document.getElementById('texto-tema').textContent =
        document.documentElement.getAttribute('data-tema') === 'claro' ? 'Modo claro' : 'Modo oscuro';

    // Las alertas de éxito se ocultan solas después de unos segundos.
    document.querySelectorAll('.alert-success').forEach(function (alerta) {
        setTimeout(function () {
            alerta.classList.add('oculta');
            setTimeout(function () { alerta.remove(); }, 450);
        }, 4500);
    });

    // Los números del resumen cuentan hacia arriba al cargar la página.
    document.querySelectorAll('.stat-seg .value').forEach(function (nodo) {
        const texto = nodo.textContent.trim();
        const coincide = texto.match(/^(\$?)([\d,]+)(\.\d+)?$/);
        if (!coincide) return;

        const prefijo   = coincide[1];
        const entero    = parseInt(coincide[2].replace(/,/g, ''), 10);
        const decimales = coincide[3] ? coincide[3].length - 1 : 0;
        const final     = parseFloat(String(entero) + (coincide[3] || ''));
        if (!isFinite(final) || final === 0) return;

        const duracion = 600;
        const inicio = performance.now();
        function pinta(ahora) {
            const t = Math.min((ahora - inicio) / duracion, 1);
            const suavizado = 1 - Math.pow(1 - t, 3);
            const valor = final * suavizado;
            nodo.textContent = prefijo + valor.toLocaleString('es-MX', {
                minimumFractionDigits: decimales, maximumFractionDigits: decimales,
            });
            if (t < 1) requestAnimationFrame(pinta);
        }
        requestAnimationFrame(pinta);
    });
</script>
</body>
</html>
