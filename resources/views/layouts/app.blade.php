<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="logo">◧</span>
            <span>POS Extra</span>
        </div>

        <span class="nav-label">Principal</span>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="ic">▦</span> Inicio
        </a>
        <a href="{{ route('sales.create') }}" class="nav-item {{ request()->routeIs('sales.create') ? 'active' : '' }}">
            <span class="ic">🛒</span> Punto de venta
        </a>

        <span class="nav-label">Inventario</span>
        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
            <span class="ic">📦</span> Productos
        </a>
        <a href="{{ route('products.create') }}" class="nav-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
            <span class="ic">＋</span> Agregar producto
        </a>

        <span class="nav-label">Ventas</span>
        <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.index') ? 'active' : '' }}">
            <span class="ic">🧾</span> Historial
        </a>

        <div class="spacer"></div>

        <div class="user-card">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
            <div class="meta">
                <b>{{ auth()->user()->name ?? 'Usuario' }}</b>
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
                <h1>@yield('title', 'Panel')</h1>
                <div class="sub">@yield('subtitle', '')</div>
            </div>
            <div>@yield('actions')</div>
        </header>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">✓ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">⚠ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
