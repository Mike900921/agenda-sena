<div class="modal fade" id="fullscreenBannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-black">

            {{-- HEADER --}}
            <div class="modal-header border-0 position-absolute top-0 start-0 z-3 w-100">
                <h5 class="modal-title text-white">
                    {{ $imagenesPublicidad->isNotEmpty() ? 'Próximos Eventos' : 'Eventos Recientes' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0">

                {{-- ================= PUBLICIDAD ================= --}}
                @if ($imagenesPublicidad->isNotEmpty())

                    <div id="publicidadCarousel" class="carousel slide h-100" data-bs-ride="carousel"
                        data-bs-interval="15000">
                        <div class="carousel-inner h-100">

                            @foreach ($imagenesPublicidad as $publicidad)
                                <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }} position-relative">

                                    <img src="{{ asset('storage/' . $publicidad->publicidad) }}" class="w-100 h-100"
                                        style="object-fit:contain; background:#eee">

                                    {{-- 🔥 UNA SOLA CAPTION --}}
                                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded p-4 text-start">

                                        <h1 class="fw-bold mb-2">
                                            {{ $publicidad->nomEvento }}
                                        </h1>

                                        <p class="fs-4 mb-0">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($publicidad->fechaEvento)->format('d M Y') }}
                                        </p>

                                        <h1 class="fw-bold mb-2">
                                            {{ $publicidad->categoria->nomCategoria ?? 'Categoría no disponible' }}
                                        </h1>
                                        <p class="fs-4 mb-0">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $publicidad->ambiente->pla_amb_descripcion ?? 'Ambiente no disponible' }}
                                        </p>
                                        <h1 class="fw-bold mb-2">
                                            {{ $publicidad->descripcion ?? 'descripcion no disponible' }}
                                        </h1>
                                    </div>

                                </div>
                            @endforeach

                        </div>

                        {{-- FLECHAS --}}
                        <button class="carousel-control-prev" type="button" data-bs-target="#publicidadCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#publicidadCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                    {{-- ================= EVENTOS REALIZADOS ================= --}}
                @elseif ($imagenesBanner->isNotEmpty())
                    <div id="fotosEventosCarousel" class="carousel slide h-100" data-bs-ride="carousel"
                        data-bs-interval="20000">

                        @foreach ($imagenesBanner as $banner)
                            <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }}">

                                <img src="{{ asset('storage/' . $banner->publicidad) }}" class="w-100 h-100"
                                    style="object-fit:contain; background:#000">

                                {{-- INFO EVENTO --}}
                                <div class="carousel-caption bg-dark bg-opacity-75 rounded p-4 text-start">

                                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded p-4 text-start">

                                        <h1 class="fw-bold mb-2">
                                            {{ $publicidad->nomEvento }}
                                        </h1>

                                        <p class="fs-4 mb-1">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($publicidad->fechaEvento)->format('d M Y') }}
                                        </p>

                                        <p class="fs-4 mb-1">
                                            <i class="bi bi-tags"></i>
                                            {{ optional($publicidad->evento->categoria)->nomCategoria ?? 'Categoría no disponible' }}
                                        </p>

                                        <p class="fs-4 mb-1">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ optional($publicidad->evento->ambiente)->pla_amb_descripcion ?? 'Ambiente no disponible' }}
                                        </p>

                                        <p class="fs-4 mb-0">
                                            {{ $publicidad->descripcion ?? 'Descripción no disponible' }}
                                        </p>

                                    </div>


                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- FLECHAS --}}
                    <button class="carousel-control-prev" type="button" data-bs-target="#fotosEventosCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#fotosEventosCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>

            {{-- ================= SIN IMÁGENES ================= --}}
                @else
            <div class="d-flex h-100 justify-content-center align-items-center text-white">
                <h4>No hay imágenes disponibles</h4>
            </div>
            @endif

        </div>
    </div>
</div>
</div>
