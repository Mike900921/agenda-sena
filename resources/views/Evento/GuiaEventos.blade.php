<div class="modal fade" id="helpCenterModal" tabindex="-1" aria-labelledby="helpCenterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background-color: #f8f9fa;">
            <div class="modal-header border-0 position-absolute top-0 start-0" style="z-index: 10;">
                <h5 class="modal-title text-dark shadow-lg" id="helpCenterModalLabel">Centro de Ayuda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-6">
                <div class="container-fluid h-100 d-flex flex-column align-items-center justify-content-center">
                    <h2 class="mb-5 fw-bold" style="font-size: 2rem;">¿En qué podemos ayudarte?</h2>
                    <div class="d-grid gap-3 col-6 mx-auto">
                        <button class="btn btn-lg btn-success" id="showTutorialBtn">
                            <i class="bi bi-book me-2"></i> Tutorial Paso a Paso
                        </button>
                        <button class="btn btn-lg btn-info" id="showHelpCardsBtn">
                            <i class="bi bi-question-circle me-2"></i> Tarjetas de Ayuda (FAQ)
                        </button>
                    </div>
                </div>

                <div id="tutorialDiapositivas"
                    class="d-none h-100 position-absolute top-0 start-0 w-100 bg-light p-4 overflow-auto">
                    <button class="btn btn-secondary mb-3" id="backToHelpMenu">
                        <i class="bi bi-arrow-left me-2"></i> Volver al Menú de Ayuda
                    </button>
                    <div id="tutorialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <h1>Guide for Agenda CDTI-SENA</h1>
                                <h3 class="step-title">1: Click Botón “Iniciar sesión”</h3>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_562a4f12-62db-4e82-90f0-3671b102927d.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">2: Ingresar</h3>
                                <p class="step-description">Ingresa las credenciales autorizadas</p>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_fcb6221b-7d4a-4119-a77e-bd16062c3d76.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">3: Campana de notificaciones</h3>
                                <p class="step-description">Clic en campana de notificaciones</p>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_5dca0ff0-0000-4092-808f-ac16215751ba.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">4: Confirmaciones PTE</h3>
                                <p class="step-description">Pestaña de Eventos Pendientes por confirmación. Se da clic
                                    en "Confirmar" para asignar evento.</p>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_dbba8f07-48ee-4c2c-8256-c2ac27db39f8.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">5: Click here</h3>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_adf282f5-7cbf-418a-8750-fa3f743408ed.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">6: Fecha asignada</h3>
                                <p class="step-description">Verificamos que esté asignada</p>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_873e97f8-a7bb-499b-af54-eb5f8fda0fdf.png">
                            </div>

                            <div class="carousel-item">
                                <h3 class="step-title">7: Click el botón “Cerrar”</h3>
                                <img class="step-screenshot"
                                    src="https://driveway-media-prd.s3.amazonaws.com/screenshots/abd3e711-c336-4610-b138-632e0aef2305/content_d70743cf-c2ff-47b9-bec4-923274c78fed.png">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#tutorialCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#tutorialCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>
                </div>

                <div id="helpCardsContent"
                    class="d-none h-100 position-absolute top-0 start-0 w-100 bg-light p-4 overflow-auto">
                    <button class="btn btn-secondary mb-3" id="backToHelpMenuFromCards">
                        <i class="bi bi-arrow-left me-2"></i> Volver al Menú de Ayuda
                    </button>
                    <h3 class="mb-4">Tarjetas de Ayuda / Preguntas Frecuentes</h3>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">
                                    ¿Cómo solicito un evento nuevo?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Para solicitar un evento, haz clic en el botón "Solicitar Evento" en la pantalla
                                    principal. Luego, sigue los pasos llenando la información requerida como la persona
                                    que solicita, lugar, fecha y hora.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    ¿Puedo editar un evento ya enviado?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Actualmente, los eventos enviados quedan pendientes de confirmación. Para realizar
                                    cambios, por favor contacta al administrador del sistema.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTres">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTres">
                                    ¿Puedo confirmar un evento?
                                </button>
                            </h2>
                            <div id="collapseTres" class="accordion-collapse collapse" aria-labelledby="headingTres"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Actualmente, los eventos pendientes por confirmar aparecen en la campana de
                                    notificaciones.
                                    Una vez allí podrás observar los eventos pendientes por confirmar y dar clic en
                                    <b>Confirmar</b> o <b>Rechazar</b>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (typeof window.Shepherd === 'undefined') {
                console.error('❌ Shepherd no está cargado. Guía deshabilitada.');
                return;
            }

            const tour = new Shepherd.Tour({
                useModalOverlay: true,
                defaultStepOptions: {
                    cancelIcon: {
                        enabled: true
                    },
                    scrollTo: true
                }
            });

            tour.addStep({
                title: 'Bienvenido',
                text: 'Este es el panel de reportes',
                buttons: [{
                        text: 'Salir',
                        action: tour.cancel
                    },
                    {
                        text: 'Continuar',
                        action: tour.next
                    }
                ]
            });

            const btn = document.getElementById('toggleAyudaBtn2');
            if (btn) {
                btn.addEventListener('click', () => tour.start());
            }
        });
    </script>
@endpush
