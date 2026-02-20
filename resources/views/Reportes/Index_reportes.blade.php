@extends('Layouts.plantilla')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
<link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
@endsection

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800 text-center">Panel de Reportes</h1>

    <div class="d-flex justify-content-start mb-4">
        <a href="{{ route('calendario.index') }}" class="btn btn-success me-2">
           <i class="bx bxs-left-arrow" style="transform: scaleY(-1);"></i>
        </a>
    </div>

    <!-- Estadísticas -->
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <a href="#" class="btn-modal-eventos" data-tipo="mes" data-bs-toggle="modal" data-bs-target="#modalEventos"
                style="text-decoration: none;">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Eventos del Mes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $estadisticas['totalEventosMes'] }}</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="#" class="btn-modal-eventos" data-tipo="anio" data-bs-toggle="modal" data-bs-target="#modalEventos"
                style="text-decoration: none;">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Eventos del Año</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $estadisticas['totalEventosAnio'] }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-end">
            <div class="dropdown">
                <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Filtrar Por: <span id="filtro-actual">Ambiente</span>
                </button>

                <ul class="dropdown-menu">
                    <li><a class="dropdown-item filtro-opcion active" data-filtro="ambiente">Ambiente</a></li>
                    <li><a class="dropdown-item filtro-opcion" data-filtro="encargado">Encargado</a></li>
                    <li><a class="dropdown-item filtro-opcion" data-filtro="categoria">Categoría</a></li>
                    <li><a class="dropdown-item filtro-opcion" data-filtro="mes">Mes</a></li>
                    <li><a class="dropdown-item filtro-opcion" data-filtro="anio">Año</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Gráfica -->
    <div class="row">
        <div class="col-lg-8 mx-auto mb-4">
            <div class="card shadow">
                <div class="card-header" id="titulo-grafica">Eventos por Ambiente</div>
                <div class="card-body">
                    <canvas id="grafica-principal"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Eventos -->
    <div class="modal fade" id="modalEventos" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEventosLabel">Eventos</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="modalEventosBody">
                    <p>Cargando eventos...</p>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {

    /* ---------------------- GRAFICA INICIAL ---------------------- */
    const ctx = document.getElementById('grafica-principal').getContext('2d');
    let graficaPrincipal = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($estadisticas['eventosPorAmbiente']->pluck('etiqueta')) !!},
            datasets: [{
                label: 'Eventos por Ambiente',
                data: {!! json_encode($estadisticas['eventosPorAmbiente']->pluck('total')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });

    /* ---------------------- FILTROS ---------------------- */
    $('.filtro-opcion').click(function (e) {
        e.preventDefault();

        $('.filtro-opcion').removeClass('active');
        $(this).addClass('active');

        const filtro = $(this).data('filtro');

        $('#filtro-actual').text($(this).text());

        fetch(`/reportes/filtrar?filtro=${filtro}`)
            .then(r => r.json())
            .then(data => actualizarGrafica(data, filtro))
            .catch(err => console.error(err));
    });

    function actualizarGrafica(data, filtro) {
        let titulo = '';
        let tipo = 'bar';
        let bg = 'rgba(54, 162, 235, 0.2)';
        let border = 'rgba(54, 162, 235, 1)';

        switch (filtro) {
            case 'ambiente': titulo = 'Eventos por Ambiente'; break;
            case 'encargado': titulo = 'Eventos por Encargado'; break;
            case 'categoria': titulo = 'Eventos por Categoría'; break;
            case 'mes':
                titulo = 'Eventos Mensuales';
                tipo = 'line';
                bg = 'rgba(75, 192, 192, 0.2)';
                border = 'rgba(75, 192, 192, 1)';
                break;
            case 'anio': titulo = 'Eventos Anuales'; break;
        }

        $('#titulo-grafica').text(titulo);

        graficaPrincipal.data.labels = data.map(i => i.etiqueta);
        graficaPrincipal.data.datasets[0].data = data.map(i => i.total);
        graficaPrincipal.data.datasets[0].label = titulo;
        graficaPrincipal.data.datasets[0].backgroundColor = bg;
        graficaPrincipal.data.datasets[0].borderColor = border;
        graficaPrincipal.type = tipo;

        graficaPrincipal.update();
    }

    /* ---------------------- MODAL EVENTOS (MES / AÑO) ---------------------- */
    $('.btn-modal-eventos').click(function () {

        const tipo = $(this).data('tipo');
        $('#modalEventosLabel').text(tipo === 'mes' ? 'Eventos del Mes' : 'Eventos del Año');
        $('#modalEventosBody').html('<p>Cargando eventos...</p>');

        fetch(`/reportes/eventos/${tipo}`)
            .then(r => r.json())
            .then(eventos => {

                if (eventos.length === 0) {
                    $('#modalEventosBody').html('<p>No hay eventos registrados.</p>');
                    return;
                }

                let html = '<div class="row">';

                eventos.forEach(e => {
                    html += `
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 shadow-sm border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title text-success">${e.nomEvento}</h6>
                                    <p><i class='bx bx-calendar'></i> <strong>Fecha:</strong> ${e.fechaEventoFormatted}</p>
                                    <p><i class='bx bx-user-circle'></i> <strong>Solicitante:</strong> ${e.nomSolicitante}</p>
                                    <p><strong>📍Ambiente:</strong> ${e.ambiente ?? 'Sin ambiente'}</p>
                                    <p><strong>🧾Categoría:</strong> ${e.categoria ?? 'Sin categoría'}</p>
                                    <p><strong>👁️Visualizaciones:</strong> ${e.visualizaciones ?? 0}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });

                html += '</div>';
                $('#modalEventosBody').html(html);

            })
            .catch(() => $('#modalEventosBody').html('<p>Error cargando eventos.</p>'));
    });

    /* ---------------------- SHEPHERD OPCIONAL ---------------------- */
    if (typeof Shepherd !== 'undefined') {
        const tour = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-purple-dark'
            }
        });
        tour.addStep({
            text: 'Bienvenido al panel de reportes',
            attachTo: { element: '#titulo-grafica', on: 'bottom' }
        });
        // tour.start(); // Descomenta para iniciar el tour automáticamente
    } else {
        console.warn('Shepherd no está cargado. Guía deshabilitada.');
    }

});
</script>

@endsection
