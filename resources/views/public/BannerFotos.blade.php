<!-- Bloque BANNER -->





@if (!isset($ocultarBanner) || !$ocultarBanner)
    @if (isset($imagenesBanner) && $imagenesBanner->isNotEmpty())
        <div id="bannerCarousel" class="carousel slide mb-4 position-relative" data-bs-ride="carousel"
            data-bs-interval="10000" data-bs-wrap="true">

            <!-- Botón fullscreen (abre modal) -->
            <!-- Botón de pantalla completa -->
            <button type="button" class="btn btn-sm btn-dark btn-fullscreen-banner" data-bs-toggle="modal"
                data-bs-target="#modalFullscreenBanner" title="Pantalla completa">
                <i class="bi bi-arrows-fullscreen"></i>
            </button>


            <div class="carousel-inner">
                @foreach ($imagenesBanner as $index => $banner)
                    @php
                        $ruta = $banner->ruta ?? ($banner->publicidad ?? null);
                        $rutaImagen = $ruta ? public_path('storage/' . $ruta) : null;
                    @endphp

                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        @if ($ruta && file_exists($rutaImagen))
                            <img src="{{ asset('storage/' . $ruta) }}" class="d-block bannerFotos-img-contain"
                                alt="Foto de evento">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-white w-100 h-100 bg-secondary"
                                style="height: 400px;">
                                <p class="m-0">Imagen no disponible</p>
                            </div>
                        @endif

                        <div class="carousel-caption d-none d-md-block">
                            <div class="banner-caption-bg text-start">

                                <h5 class="banner-caption-text mb-2">
                                    {{ $banner->evento->nomEvento ?? 'Evento sin nombre' }}
                                </h5>

                                <div class="small text-white-50">

                                    @if (!empty($banner->evento->fecha_evento))
                                        <div>
                                            <i class="bi bi-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($banner->evento->fecha_evento)->format('d M Y') }}
                                        </div>
                                    @endif

                                    @if (!empty($banner->evento->hora_inicio))
                                        <div>
                                            <i class="bi bi-clock"></i>
                                            {{ $banner->evento->hora_inicio }}
                                            @if (!empty($banner->evento->hora_fin))
                                                – {{ $banner->evento->hora_fin }}
                                            @endif
                                        </div>
                                    @endif

                                    @if (optional($banner->evento->categoria)->nomCategoria)
                                        <div>
                                            <i class="bi bi-tags"></i>
                                            {{ $banner->evento->categoria->nomCategoria }}
                                        </div>
                                    @endif

                                    @if (optional($banner->evento->ambiente)->pla_amb_descripcion)
                                        <div>
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $banner->evento->ambiente->pla_amb_descripcion }}
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    @else
        {{-- No mostrar nada si no hay imágenes --}}
    @endif
@endif
<!-- Modal fullscreen de banner -->
<div class="modal fade" id="modalFullscreenBanner" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-black">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Vista completa del banner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-0">
               {{-- <div id="carouselFullscreen" class="carousel slide h-100" data-bs-ride="carousel"> --}}
                    <div id="carouselFullscreen" class="carousel slide h-100" data-bs-ride="carousel"
                        data-bs-interval="15000">
                        <div class="carousel-inner h-100">
                            @foreach ($imagenesBanner as $index => $banner)
                                @php
                                    $ruta = $banner->ruta ?? ($banner->publicidad ?? null);
                                    $rutaImagen = $ruta ? public_path('storage/' . $ruta) : null;
                                @endphp
                                <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }} position-relative">

                                    @if ($ruta && file_exists($rutaImagen))
                                        <img src="{{ asset('storage/' . $ruta) }}"
                                            class="d-block w-100 h-100 img-fullscreen-modal" alt="Evento">
                                    @endif

                                    <!-- 🔥 INFO EVENTO FULLSCREEN -->
                                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded p-3">

                                        <h5 class="mb-2">
                                            {{ $banner->evento->nomEvento ?? 'Evento sin nombre' }}
                                        </h5>

                                        @if (!empty($banner->evento->fecha_evento))
                                            <div>
                                                <i class="bi bi-calendar-event"></i>
                                                {{ \Carbon\Carbon::parse($banner->evento->fecha_evento)->format('d M Y') }}
                                            </div>
                                        @endif

                                        @if (!empty($banner->evento->hora_inicio))
                                            <div>
                                                <i class="bi bi-clock"></i>
                                                {{ $banner->evento->hora_inicio }}
                                                @if (!empty($banner->evento->hora_fin))
                                                    – {{ $banner->evento->hora_fin }}
                                                @endif
                                            </div>
                                        @endif

                                        @if (optional($banner->evento->categoria)->nomCategoria)
                                            <div>
                                                <i class="bi bi-tags"></i>
                                                {{ $banner->evento->categoria->nomCategoria }}
                                            </div>
                                        @endif

                                        @if (optional($banner->evento->ambiente)->pla_amb_descripcion)
                                            <div>
                                                <i class="bi bi-geo-alt"></i>
                                                {{ $banner->evento->ambiente->pla_amb_descripcion }}
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselFullscreen"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselFullscreen"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BANNER FOTOS -->
