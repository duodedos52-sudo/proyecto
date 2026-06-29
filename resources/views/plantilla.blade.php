<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('estilos')
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="logo">◧</span>
            <span>POS Extra</span>
        </div>

        <span class="nav-label">Principal</span>
        <a href="{{ route('panel') }}" class="nav-item {{ request()->routeIs('panel') ? 'active' : '' }}">
            <span class="ic">▦</span> Inicio
        </a>
        <a href="{{ route('ventas.nueva') }}" class="nav-item {{ request()->routeIs('ventas.nueva') ? 'active' : '' }}">
            <span class="ic">🛒</span> Punto de venta
        </a>

        <span class="nav-label">Inventario</span>
        <a href="{{ route('productos.indice') }}" class="nav-item {{ request()->routeIs('productos.indice') ? 'active' : '' }}">
            <span class="ic">📦</span> Productos
        </a>
        <a href="{{ route('productos.crear') }}" class="nav-item {{ request()->routeIs('productos.crear') ? 'active' : '' }}">
            <span class="ic">＋</span> Agregar producto
        </a>

        <span class="nav-label">Ventas</span>
        <a href="{{ route('ventas.historial') }}" class="nav-item {{ request()->routeIs('ventas.historial') ? 'active' : '' }}">
            <span class="ic">🧾</span> Historial
        </a>

        <div class="spacer"></div>

        <div class="user-card">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}</span>
            <div class="meta">
                <b>{{ auth()->user()->nombre ?? 'Usuario' }}</b>
                <span>{{ auth()->user()->email ?? '' }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
            @csrf
            <button class="btn btn-ghost btn-block" type="submit">Cerrar sesión</button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('titulo', 'Panel')</h1>
                <div class="sub">@yield('subtitulo', '')</div>
            </div>
            <div>@yield('acciones')</div>
        </header>

        <div class="content">
            @if (session('exito'))
                <div class="alert alert-success">✓ {{ session('exito') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">⚠ {{ session('error') }}</div>
            @endif

            @yield('contenido')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
