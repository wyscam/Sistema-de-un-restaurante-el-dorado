<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurante El Dorado - Espinar, Cusco</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Estilos Modulares de El Dorado -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/welcome.css') }}">
</head>
<body class="welcome-body">
    <div class="welcome-container text-center">
        <div class="welcome-header">
            <img src="{{ asset('images/logodorado.jpeg') }}" alt="Logo de El Dorado" class="welcome-logo">
            <div class="mb-2">
                <span class="welcome-badge">Espinar – Cusco, Perú</span>
            </div>
            <h1 class="brand-title mb-2 text-warning">RESTAURANTE EL DORADO</h1>
            <p class="text-white-50 mb-0">Sistema Integral de Gestión Gastronómica y Operación de Salón</p>
        </div>
        <div class="welcome-content">
            <p class="text-secondary mb-4">Bienvenido al sistema administrativo y de comandería de El Dorado. Ingrese con sus credenciales de personal autorizado.</p>
            <div class="d-flex justify-content-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-dorado welcome-nav-btn">
                        <i class="bi bi-speedometer2 me-1"></i> Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-dorado welcome-nav-btn">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Acceso al Sistema
                    </a>
                @endauth
            </div>
        </div>
        <div class="bg-light py-3 border-top text-muted small">
            Restaurante El Dorado &bull; Calle Colón s/n, Espinar &copy; {{ date('Y') }}
        </div>
    </div>
</body>
</html>
