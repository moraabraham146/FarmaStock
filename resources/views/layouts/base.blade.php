<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FarmaStock')</title>

    <!-- Bootstrap 5.3.3 vía CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Vite para inyectar tus estilos personalizados y JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-image: url("{{ asset('img/fondo.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient mb-4">
        <div class="container">
            <a class="navbar-brand fs-3 fw-bold" href="/">💊 FarmaStock</a>
            <ul class="navbar-nav ms-auto flex-row gap-3">
                <li class="nav-item"><a class="nav-link {{ request()->is('inventario*') ? 'active fw-semibold' : '' }}" href="/inventario">Almacén</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('medicinas.*') ? 'active fw-semibold' : '' }}" href="{{ route('medicinas.index') }}">Medicinas</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('categorias.*') ? 'active fw-semibold' : '' }}" href="{{ route('categorias.index') }}">Categorías</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('proveedores.*') ? 'active fw-semibold' : '' }}" href="{{ route('proveedores.index') }}">Proveedores</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('movimientos.*') ? 'active fw-semibold' : '' }}" href="{{ route('movimientos.index') }}">Movimientos</a></li>
            </ul>
        </div>
    </nav>

    <main class="container flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Corrige los siguientes errores:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($errors->has('error'))
            <div class="alert alert-danger">{{ $errors->first('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark bg-gradient text-white text-center py-3 mt-5">
        <div class="container">
            <small>&copy; {{ date('Y') }} FarmaStock · Sistema de inventario de medicinas</small>
        </div>
    </footer>
    
    <!-- JS de Bootstrap para componentes interactivos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>