<nav class="col-6 col-md-3 sidebar-container shadow-lg">

    <!-- LISTA DE EVENTOS -->
    <h3 class="sidebar-title">
        Eventos del {{ now()->day }} de {{ now()->locale('es')->monthName }}
    </h3>

    <div id="event-list-sideBar" style="max-height: 200px; overflow-y: auto;">
        <!-- Aquí se insertan las cards dinámicamente -->
    </div>

    <p id="no-events" class="d-none text-muted mt-2">No hay nada agendado.</p>

    <!-- BUSCAR POR NOMBRE -->
    <div class="search-box-card mt-4">
        <div class="search-box-title">Buscar por nombre</div>

        <form class="sidebar-form" onsubmit="event.preventDefault(); buscarEventoPorNombre()">

            <label class="form-label">Nombre del evento</label>
            <div class="d-flex">
                <input type="text" class="form-control form-control-sm me-2" id="nombreEvento"
                    placeholder="Buscar Evento">

                <button type="submit" class="btn-personalizado btn-search">
                    <i class='bx bx-search-alt-2 text-white'></i>
                </button>
            </div>
        </form>
    </div>

    <!-- BUSCAR POR FECHA -->
    <div class="search-box-card">
        <div class="search-box-title">Buscar por fecha</div>

        <form class="sidebar-form" onsubmit="event.preventDefault(); buscarEventoPorFecha()">

            <label class="form-label">Fecha del evento</label>
            <div class="d-flex">
                <input type="date" class="form-control form-control-sm me-2" id="fechaEvento">

                <button type="submit" class="btn-personalizado btn-search">
                    <i class='bx bx-search-alt-2 text-white'></i>
                </button>
            </div>
        </form>
    </div>

    <!-- ACCIONES -->
    <div class="sidebar-actions mt-3">
        <button class="btn btn-secondary-personalizado" id="agregarEvento">
            <i class="bx bxs-add-to-queue text-white"></i> Agregar Evento
        </button>

        <button class="btn btn-secondary-personalizado" id="reportes">
            <i class='bx bxs-report text-white'></i> Reportes
        </button>

        <button class="btn btn-secondary-personalizado" data-bs-toggle="modal" data-bs-target="#modalCalendarioMensual">
            <i class='bx bxs-calendar-edit text-white'></i> Diseño Calendario
        </button>
    </div>

</nav>



<script>
    let fechaActual = new Date();
    const notyf = new Notyf({
        duration: 4000,
        position: {
            x: 'center',
            y: 'top',
        }
    });

    // Función para crear cards de evento reutilizable
    function crearCardEvento(evento, tipo = 'sidebar') {
        // Configuración según el tipo de vista
        const config = {
            'sidebar': {
                containerClass: 'col-12 mb-3',
                cardClass: 'card',
                titleClass: 'card-title',
                showImage: false,
                showFullInfo: false,
                showActions: true,
                actionBtnClass: 'btn btn-success',
                actionBtnText: 'Ver Detalles'
            },
            'modal': {
                containerClass: 'col-12 mb-4',
                cardClass: 'card',
                titleClass: 'card-title text-success',
                showImage: false,
                showFullInfo: false,
                showActions: true,
                actionBtnClass: 'btn btn-primary mt-2',
                actionBtnText: 'Ver detalles'
            },
            'detalle': {
                containerClass: 'col-6 mb-4',
                cardClass: 'card',
                titleClass: 'card-title text-success',
                showImage: true,
                showFullInfo: true,
                showActions: true
            }
        } [tipo];

        // Crear elementos contenedores
        const container = document.createElement('div');
        container.className = config.containerClass;

        const card = document.createElement('div');
        card.className = config.cardClass;
        card.style.width = '100%';

        // Agregar imagen si corresponde
        if (config.showImage && evento.evento.publicidad) {
            const cardImg = document.createElement('img');
            cardImg.className = 'card-img-top';
            cardImg.src = `/storage/${evento.evento.publicidad}`;
            cardImg.alt = 'Publicidad del evento';
            cardImg.style.maxWidth = '100%';
            cardImg.style.height = 'auto';
            card.appendChild(cardImg);
        }

        // Crear cuerpo de la card
        const cardBody = document.createElement('div');
        cardBody.className = 'card-body';

        // Título del evento
        const cardTitle = document.createElement('h5');
        cardTitle.className = config.titleClass;
        cardTitle.textContent = evento.evento.nomEvento;
        cardBody.appendChild(cardTitle);

        // Descripción del evento
        const cardDescripcion = document.createElement('p');
        cardDescripcion.className = 'card-text';
        cardDescripcion.innerHTML = `<b>Descripción:</b> ${evento.evento.descripcion}`;
        cardBody.appendChild(cardDescripcion);

        // Información adicional común
        const cardAmbiente = document.createElement('p');
        cardAmbiente.className = 'card-text';
        cardAmbiente.innerHTML = `<b>Ambiente:</b> ${evento.ambiente.pla_amb_descripcion}`;
        cardBody.appendChild(cardAmbiente);

        const cardHorario = document.createElement('p');
        cardHorario.className = 'card-text';
        cardHorario.innerHTML = `<b>Horario:</b> ${evento.horario.inicio} - ${evento.horario.fin}`;
        cardBody.appendChild(cardHorario);

        // Información detallada solo para vista de detalle
        if (config.showFullInfo) {
            const cardCategoria = document.createElement('p');
            cardCategoria.className = 'card-text';
            cardCategoria.innerHTML = `<b>Categoría:</b> ${evento.categoria.nomCategoria}`;
            cardBody.appendChild(cardCategoria);

            const cardEncargado = document.createElement('p');
            cardEncargado.className = 'card-text';
            cardEncargado.innerHTML = `<b>Encargado:</b> ${evento.encargado.par_nombres}`;
            cardBody.appendChild(cardEncargado);
        }

        // Botones de acción
        if (config.showActions) {
            const cardActions = document.createElement('div');
            cardActions.className = 'd-flex justify-content-between mt-3';

            if (tipo !== 'detalle') {
                // Botón para ver detalles (solo en sidebar y modal)
                const btnDetalles = document.createElement('button');
                btnDetalles.className = config.actionBtnClass;
                btnDetalles.textContent = config.actionBtnText;
                btnDetalles.addEventListener('click', () => {
                    if (tipo === 'modal') {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
                        if (modal) modal.hide();
                    }
                    verDetalleEventos(evento);
                });
                cardActions.appendChild(btnDetalles);
            } else {
                // Botones para vista de detalle (actualizar y eliminar)
                const btnActualizar = document.createElement('a');
                btnActualizar.className = 'btn btn-warning';
                btnActualizar.href = `{{ route('eventos.editarEvento', '') }}/${evento.evento.idEvento}`;
                btnActualizar.textContent = 'Actualizar';

                const btnEliminar = document.createElement('button');
                btnEliminar.className = 'btn btn-danger';
                btnEliminar.setAttribute('data-nombre-evento', evento.evento.nomEvento);
                btnEliminar.setAttribute('data-id-evento', evento.evento.idEvento);
                btnEliminar.textContent = 'Eliminar';

                cardActions.appendChild(btnActualizar);
                cardActions.appendChild(btnEliminar);
            }

            cardBody.appendChild(cardActions);
        }

        // Ensamblar la card
        card.appendChild(cardBody);
        container.appendChild(card);

        return container;
    }

    // Función para mostrar eventos en la sidebar
    function mostrarEventosEnSidebar(eventos) {
        const eventList = document.getElementById('event-list-sideBar');
        const noEvents = document.getElementById('no-events');

        eventList.innerHTML = '';
        noEvents.classList.add('d-none');

        if (eventos && eventos.length > 0) {
            eventos.forEach(evento => {
                if (evento.evento.estadoEvento == 1) {
                    const card = crearCardEvento(evento, 'sidebar');
                    eventList.appendChild(card);
                }
            });
        } else {
            noEvents.classList.remove('d-none');
        }
    }

    // Función para mostrar eventos en el modal
    function mostrarEventosEnModal(eventos, titulo = 'Resultados de búsqueda') {
        const eventModal = document.getElementById('eventModal');
        const tituloEventos = document.getElementById('tituloEventos');
        const eventosList = document.getElementById('eventosList');

        tituloEventos.textContent = titulo;
        eventosList.innerHTML = '';

        if (eventos && eventos.length > 0) {
            eventos.forEach(evento => {
                if (evento.evento.estadoEvento != 2) {
                    const card = crearCardEvento(evento, 'modal');
                    eventosList.appendChild(card);
                }
            });

            const modal = new bootstrap.Modal(eventModal);
            modal.hide(); // Cerrar el modal si ya estaba abierto
            modal.show();
        } else {
            notyf.error('No se encontraron eventos');
        }
    }

    // Función para buscar eventos por día
    function buscarEventoDia(fecha) {
        const anio = fecha.getFullYear();
        const mes = fecha.getMonth() + 1;
        const dia = fecha.getDate();

        const baseRuta = "{{ route('eventos.buscar') }}";
        fetch(`${baseRuta}?dia=${dia}&mes=${mes}&anio=${anio}`)
            .then(response => response.json())
            .then(data => {
                mostrarEventosEnSidebar(data.data);
            })
            .catch(error => {
                notyf.error('Error al buscar eventos');
            });
    }

    // Función para buscar eventos por nombre
    function buscarEventoPorNombre() {
        const nombreInput = document.getElementById('nombreEvento');
        const nombre = nombreInput.value;
        const baseRuta = "{{ route('eventos.buscarEventoPorNombre') }}";

        fetch(`${baseRuta}?nombre=${nombre}`)
            .then(response => response.json())
            .then(data => {

                const titulo = `Resultados de búsqueda: "${nombre}"`;
                mostrarEventosEnModal(data.evento, titulo);
                nombreInput.value = '';
            })
            .catch(error => {
                nombreInput.value = '';
                notyf.error('No se encontraron eventos con ese nombre');
            });
    }

    // Función para buscar eventos por fecha
    function buscarEventoPorFecha() {
        const fechaInput = document.getElementById('fechaEvento');
        const fecha = fechaInput.value;
        const fechaFormateada = new Date(fecha);

        const anio = fechaFormateada.getFullYear();
        const mes = fechaFormateada.getMonth() + 1;
        const dia = fechaFormateada.getDate() + 1;

        const baseRuta = "{{ route('eventos.buscar') }}";
        fetch(`${baseRuta}?dia=${dia}&mes=${mes}&anio=${anio}`)
            .then(response => response.json())
            .then(data => {
                const eventosDb = data.data;
                if (eventosDb.length === 0) {
                    notyf.error('No se encontraron eventos para la fecha seleccionada');
                    return;
                }
                eventosDb.forEach(evento => {
                    mostrarEventosEnModal(eventosDb,
                        `Resultados de búsqueda: ${evento.evento.fechaEvento}`);
                });
            })
            .catch(error => {
                notyf.error('No se encontraron eventos para la fecha seleccionada');
            });
    }

    // Función para ver detalles de un evento
  function verDetalleEventos(evento) {
    const eventModal = document.getElementById('eventModal');
    const tituloEventos = document.getElementById('tituloEventos');
    const eventosList = document.getElementById('eventosList');

    // Valores por defecto si faltan datos
    const nombre = evento.evento.nomEvento || 'Sin nombre';
    const descripcion = evento.evento.descripcion || 'Sin descripción';
    const ambiente = evento.ambiente?.pla_amb_descripcion || 'Sin ambiente';
    const horarioInicio = evento.horario?.inicio || '00:00';
    const horarioFin = evento.horario?.fin || '00:00';
    const categoria = evento.categoria?.nomCategoria || 'Sin categoría';

    // Encargados
    const encargados = evento.encargados || [];
    const encargadoTexto = encargados.length > 0
        ? encargados.map(e => e.par_nombres + ' ' + e.par_apellidos).join(', ')
        : 'Sin encargado';

    // Actualizar título del modal
    tituloEventos.textContent = nombre;

    // Limpiar contenido previo
    eventosList.innerHTML = '';

    // Crear card de detalle
    const card = document.createElement('div');
    card.className = 'card';

    const cardBody = document.createElement('div');
    cardBody.className = 'card-body';

    cardBody.innerHTML = `
        <h5 class="card-title text-success">${nombre}</h5>
        <p class="card-text"><b>Descripción:</b> ${descripcion}</p>
        <p class="card-text"><b>Ambiente:</b> ${ambiente}</p>
        <p class="card-text"><b>Horario:</b> ${horarioInicio} - ${horarioFin}</p>
        <p class="card-text"><b>Categoría:</b> ${categoria}</p>
        <p class="card-text"><b>Encargado(s):</b> ${encargadoTexto}</p>
    `;

    // Agregar imagen al final si existe
    if (evento.evento.publicidad) {
        const cardImg = document.createElement('img');
        cardImg.className = 'card-img-bottom mt-3';
        cardImg.src = `/storage/${evento.evento.publicidad}`;
        cardImg.alt = 'Publicidad del evento';
        cardImg.style.maxWidth = '100%';
        cardImg.style.height = 'auto';
        cardBody.appendChild(cardImg);
    }

    // Ensamblar card
    card.appendChild(cardBody);
    eventosList.appendChild(card);

    // Mostrar modal
    const modal = new bootstrap.Modal(eventModal);
    modal.show();
}



    // Inicialización - Mostrar eventos del día actual
    const listaEventos = document.getElementById('event-list-sideBar');
    const noEventos = document.getElementById('no-events');
    buscarEventoDia(fechaActual);


    const btnAgregarEvento = document.getElementById('agregarEvento');
    const btnReportes = document.getElementById('reportes');
    const btnDisenoCalendario = document.getElementById('disenoCalendario');

    btnAgregarEvento.addEventListener('click', function() {
        const baseRutaCrearEvento = "{{ route('eventos.crearEvento') }}";
        // Redirigir a la ruta de creación de eventos
        window.location.href = `${baseRutaCrearEvento}`;
    });

    btnReportes.addEventListener('click', function() {
        const baseRutaCrearEvento = "{{ route('evento.reportes.index') }}";
        // Redirigir a la ruta de reportes
        window.location.href = `${baseRutaCrearEvento}`;
    });
</script>
@include('partials.modalCargarImagenesCalendario')

</nav>
