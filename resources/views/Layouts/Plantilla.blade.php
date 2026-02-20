<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Bootstrap CSS -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Shepherd CSS -->
    <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/shepherd.js@11.1.1/dist/css/shepherd.css" />-->


</head>

<body>

    @include('Layouts.Header')

    <div class="d-flex flex-column vh-100 bg-textureFondo">

        <div class="d-flex flex-fill">

            <!-- Sidebar Izquierda -->
            @include('partials.sideBarIzquierdo')

            <!-- Contenido Principal -->
            <main class="flex-fill p-4">
                @yield('content')
            </main>

            <!-- Aside Derecho -->
            @include('partials.modalEventos')

        </div>
    </div>

    <!-- Módulo de guía interactiva -->
    @include('Evento.GuiaEventos')

    <!-- Botón flotante de ayuda -->
    <button id="toggleAyudaBtn2"
        class="btn btn-primary position-fixed bottom-0 end-0 me-3 mb-3 z-3 rounded-circle shadow"
        style="width: 60px; height: 60px;">
        <i class="bi bi-question-lg fs-3"></i>
    </button>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Shepherd JS (ANTES del stack) -->
    <script src="https://cdn.jsdelivr.net/npm/shepherd.js@8.4.1/dist/js/shepherd.min.js"></script>

    <!-- Scripts de las vistas -->
    @stack('scripts')


</body>

</html>
