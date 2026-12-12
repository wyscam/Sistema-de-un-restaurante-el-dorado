<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Restaurante El Dorado (Espinar - Cusco)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Estilos Modulares de El Dorado -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
</head>
<body class="auth-body">

<div class="login-card row g-0">
    <!-- Columna Izquierda: Identidad del Restaurante -->
    <div class="col-lg-5 login-banner d-none d-lg-flex text-center align-items-center">
        <div>
            <img src="{{ asset('images/logodorado.jpeg') }}"
                 alt="Logo de El Dorado"
                 width="220"
                 height="220"
                 class="d-block mx-auto mb-3 login-logo">
            <h2 class="brand-title mb-1">EL DORADO</h2>
            <p class="fw-semibold mb-0 login-subtitle">
                RESTAURANTE - ESPINAR, CUSCO
            </p>
        </div>
    </div>

    <!-- Columna Derecha: Formulario de Login -->
    <div class="col-lg-7 p-4 p-md-5">
        <div class="mb-4">
            <div class="d-lg-none d-flex align-items-center gap-2 mb-3">
                <img src="{{ asset('images/logodorado.jpeg') }}"
                     alt="Logo de El Dorado"
                     width="48"
                     height="48"
                     class="rounded bg-white p-1 login-mobile-logo">
                <h4 class="brand-title mb-0">EL DORADO</h4>
            </div>
            <h3 class="fw-bold text-dark mb-1">Acceso al Sistema</h3>
            <p class="text-muted small">Ingrese su correo y contraseña para acceder al sistema.</p>
        </div>

        @if(session('info'))
            <div class="alert alert-info py-2 small d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill"></i> {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label for="password" class="form-label small fw-semibold text-secondary">Contraseña</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePass()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Recordar mi sesión en este terminal</label>
            </div>

            <button type="submit" class="btn btn-dorado w-100 rounded-pill shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
            </button>
        </form>

        <!-- Acceso Rápido Solo para el Administrador 
        <div class="mt-4 pt-3 border-top">
            <small class="text-muted fw-bold d-block mb-2 text-uppercase text-xs">
                <i class="bi bi-shield-lock-fill text-warning"></i> Cuenta de Administrador Inicial:
            </small>
            <button type="button" class="btn btn-light rounded-pill demo-chip py-1 px-3" onclick="setCred('admin@eldorado.com', 'admin123')">
                <span class="badge badge-admin">Admin</span> admin@eldorado.com &bull; admin123
            </button>
        </div>
    </div>
</div>
-->

<script>
    function setCred(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }

    function togglePass() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

</body>
</html>
