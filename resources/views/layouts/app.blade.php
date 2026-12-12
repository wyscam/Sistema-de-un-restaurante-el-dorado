<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Restaurante El Dorado - Espinar, Cusco')</title>

    <!-- Bootstrap 5.3 & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Estilos Modulares de El Dorado -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    @stack('styles')
</head>
<body class="d-flex">

    <!-- Barra Lateral (Sidebar) -->
    <aside class="sidebar d-flex flex-column flex-shrink-0 no-print">
        <!-- Logo y Denominación -->
        <div class="px-3 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center gap-2">
            <img src="{{ asset('images/logodorado.jpeg') }}"
     alt="Logo de El Dorado"
     width="64"
     height="64"
     class="rounded-3 object-fit-contain">
            <div>
                <h6 class="mb-0 text-white brand-title">EL DORADO</h6>
                <small class="brand-location text-xs">Espinar – Cusco</small>
            </div>
        </div>

        <!-- Menú de Navegación por Rol -->
        <div class="overflow-y-auto flex-grow-1 py-2">
            @php $user = Auth::user(); @endphp

            @if($user && $user->esAdmin())
                <div class="section-label">Administración</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard General
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i> Personal y Roles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('reportes.index') }}" class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i> Reportes de Ventas
                        </a>
                    </li>
                </ul>

                <div class="section-label">Catálogo e Inventario</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('categorias.index') }}" class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i> Categorías
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('productos.index') }}" class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i> Productos y Stock
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('insumos.index') }}" class="nav-link {{ request()->routeIs('insumos.*') ? 'active' : '' }}">
                            <i class="bi bi-basket3"></i> Insumos de Cocina
                        </a>
                    </li>
                </ul>
            @endif

            @if($user && ($user->esAdmin() || $user->esMozo() || $user->esLimpieza()))
                <div class="section-label">Operación de Salón</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('mesas.index') }}" class="nav-link {{ request()->routeIs('mesas.*') ? 'active' : '' }}">
                            <i class="bi bi-grid-3x3-gap"></i> Plano de Mesas
                        </a>
                    </li>
                </ul>
            @endif

            @if($user && ($user->esAdmin() || $user->esMozo()))
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('pedidos.create') }}" class="nav-link {{ request()->routeIs('pedidos.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i> Tomar Pedido
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pedidos.index') }}" class="nav-link {{ request()->routeIs('pedidos.index') || request()->routeIs('pedidos.show') ? 'active' : '' }}">
                            <i class="bi bi-receipt-cutoff"></i> Pedidos Activos
                        </a>
                    </li>
                </ul>
            @endif

            @if($user && ($user->esAdmin() || $user->esCocina()))
                <div class="section-label">Área de Producción</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('cocina.index') }}" class="nav-link {{ request()->routeIs('cocina.*') ? 'active' : '' }}">
                            <i class="bi bi-fire"></i> KDS Comandas Cocina
                        </a>
                    </li>
                </ul>
            @endif

            @if($user && ($user->esAdmin() || $user->esCajero()))
                <div class="section-label">Caja y Facturación</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('ventas.create') }}" class="nav-link {{ request()->routeIs('ventas.create') ? 'active' : '' }}">
                            <i class="bi bi-cash-coin"></i> Cobrar / Registrar Venta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.index') || request()->routeIs('ventas.show') || request()->routeIs('ventas.boleta') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i> Boletas Emitidas
                        </a>
                    </li>
                </ul>
            @endif

            @if($user && ($user->esAdmin() || $user->esLimpieza()))
                <div class="section-label">Mantenimiento y Salón</div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('limpieza.index') }}" class="nav-link {{ request()->routeIs('limpieza.*') ? 'active' : '' }}">
                            <i class="bi bi-stars"></i> Módulo de Limpieza
                        </a>
                    </li>
                </ul>
            @endif
        </div>

        <!-- Perfil y Cierre de Sesión -->
        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-truncate me-2">
                    <small class="d-block text-white fw-semibold text-truncate">{{ Auth::user()->name }}</small>
                    <span class="badge badge-role 
                        @if(Auth::user()->esAdmin()) badge-admin
                        @elseif(Auth::user()->esCajero()) badge-cajero
                        @elseif(Auth::user()->esMozo()) badge-mozo
                        @elseif(Auth::user()->esCocina()) badge-cocina
                        @else badge-limpieza @endif">
                        {{ Auth::user()->rol->nombre ?? 'Personal' }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-2" title="Cerrar Sesión">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <div class="content-area d-flex flex-column min-vh-100">
        <!-- Barra Superior -->
        <nav class="top-navbar d-flex justify-content-between align-items-center no-print">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark fs-5">@yield('page_title', 'Panel de Control')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-geo-alt-fill text-danger"></i> Espinar, Cusco &bull; {{ now()->isoFormat('D [de] MMMM, YYYY') }}
                </span>
                <span class="badge bg-light text-dark border px-3 py-2">
                    <i class="bi bi-clock"></i> <span id="reloj-vivo">{{ now()->format('H:i') }}</span>
                </span>
            </div>
        </nav>

        <!-- Mensajes Flash de Notificación -->
        <div class="container-fluid px-4 pt-3 no-print">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show card-custom border-0 border-start border-success border-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show card-custom border-0 border-start border-danger border-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-warning alert-dismissible fade show card-custom border-0 border-start border-warning border-4" role="alert">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-exclamation-circle-fill fs-5 text-warning"></i>
                        <span class="fw-bold">Por favor revise los siguientes errores:</span>
                    </div>
                    <ul class="mb-0 ps-4 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Renderizado de la Vista -->
        <main class="flex-grow-1 px-4 py-3">
            @yield('content')
        </main>

        <!-- Pie de Página -->
        <footer class="bg-white border-top py-2 px-4 text-center text-muted small no-print">
            Sistema de Información Restaurante El Dorado &bull; Provincia de Espinar – Cusco &copy; {{ date('Y') }}
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Actualizar reloj en vivo
        setInterval(() => {
            const d = new Date();
            const horas = String(d.getHours()).padStart(2, '0');
            const minutos = String(d.getMinutes()).padStart(2, '0');
            const reloj = document.getElementById('reloj-vivo');
            if (reloj) reloj.textContent = `${horas}:${minutos}`;
        }, 1000);
    </script>
    @stack('scripts')
</body>
</html>
