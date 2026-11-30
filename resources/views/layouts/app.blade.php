<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Gestor ADSO')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('aprendices.index') }}" aria-label="Gestor ADSO, inicio">
                <span class="brand-mark" aria-hidden="true">a.</span>
                <span class="brand-copy">
                    <strong>adso<span>gestión</span></strong>
                    <small>Tu camino, en orden</small>
                </span>
            </a>
            <nav class="site-nav" aria-label="Navegación principal">
                <a class="nav-link{{ request()->routeIs('aprendices.*') ? ' is-active' : '' }}" href="{{ route('aprendices.index') }}">
                    Aprendices
                </a>
                @auth
                    <a class="nav-link{{ request()->routeIs('profile.*') ? ' is-active' : '' }}" href="{{ route('profile.edit') }}">
                        Perfil
                    </a>
                    @can('manage-users')
                        <a class="nav-link{{ request()->routeIs('admin.users.*') ? ' is-active' : '' }}" href="{{ route('admin.users.index') }}">
                            Usuarios
                        </a>
                    @endcan
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link nav-logout" type="submit">Salir</button>
                    </form>
                @endauth
                <span class="nav-sparkle" aria-hidden="true">✳</span>
            </nav>
        </header>

        <main class="main-content">
            @if (session('ok'))
                <div class="flash" role="status">
                    <span class="flash-icon" aria-hidden="true">✓</span>
                    {{ session('ok') }}
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="site-footer">
            <span>Gestión con propósito</span>
            <span class="footer-heart" aria-hidden="true">♥</span>
            <span>ADSO · {{ date('Y') }}</span>
        </footer>
    </div>
</body>
</html>
