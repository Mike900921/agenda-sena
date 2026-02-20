<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento; // Importa el modelo Evento
use Illuminate\Support\Carbon;
use App\Models\FotografiaEvento\FotografiaEvento;

class PublicController extends Controller
{


  public function index()
{
    $eventos = Evento::with(['categoria', 'horario', 'ambiente', 'ficha'])
        ->whereIn('estadoEvento', [1, 3])
        ->orderBy('fechaEvento', 'asc') // 🔥 AQUÍ SE ORDENA
        ->get();

    $imagenesPublicidad = $this->obtenerImagenesPublicidad();
    $imagenesBanner = $this->obtenerImagenesBannerPorMes();
    $categorias = \App\Models\Categoria\Categoria::all();

    return view(
        'public.index',
        compact('eventos', 'imagenesBanner', 'imagenesPublicidad', 'categorias')
    );
}



    public function show($id)
    {
        // Obtener un evento específico
        $evento = Evento::with(['categoria', 'horario', 'ambiente', 'ficha'])
            ->where('idEvento', $id)
            ->where('estadoEvento', 1)
            ->firstOrFail();

        $imagenesPublicidad = $this->obtenerImagenesPublicidad();
        $imagenesBanner = $this->obtenerImagenesBannerPorMes();
        // Pasar los datos a la vista
        return view('public.show', compact('evento', 'imagenesPublicidad', 'imagenesBanner'));
    }


    /*public function obtenerImagenesBannerPorMes()
    {
        $fechaActual = Carbon::now();
        $mesActual = $fechaActual->month;
        $anioActual = $fechaActual->year;

        $eventosMesActual = Evento::where('estadoEvento', 3)
            ->whereYear('fechaEvento', $anioActual)
            ->whereMonth('fechaEvento', $mesActual)
            ->pluck('idEvento');

        $imagenes = FotografiaEvento::with([
            'evento.categoria',
            'evento.ambiente',
            'evento.horario',
            'evento.ficha'
        ])

            ->whereIn('idEvento', $eventosMesActual)
            ->get()
            ->sortByDesc(function ($foto) {
                return $foto->evento->fechaEvento ?? null;
            })
            ->values();

        if ($imagenes->isEmpty()) {
            $fechaMesAnterior = $fechaActual->copy()->subMonth();
            $mesAnterior = $fechaMesAnterior->month;
            $anioMesAnterior = $fechaMesAnterior->year;

            $eventosMesAnterior = Evento::where('estadoEvento', 3)
                ->whereYear('fechaEvento', $anioMesAnterior)
                ->whereMonth('fechaEvento', $mesAnterior)
                ->pluck('idEvento');

            $imagenes = FotografiaEvento::with([
                'evento.categoria',
                'evento.ambiente',
                'evento.horario',
                'evento.ficha'
            ])

                ->whereIn('idEvento', $eventosMesAnterior)
                ->get()
                ->sortByDesc(function ($foto) {
                    return $foto->evento->fechaEvento ?? null;
                })
                ->values();
        }

        return $imagenes;
    }*/
    public function obtenerImagenesBannerPorMes()
    {
        $fechaActual = Carbon::now();

        $eventosMesActual = Evento::where('estadoEvento', 3)
            ->whereYear('fechaEvento', $fechaActual->year)
            ->whereMonth('fechaEvento', $fechaActual->month)
            ->pluck('idEvento');

        $imagenes = FotografiaEvento::with([
            'evento.categoria',
            'evento.ambiente',
            'evento.horario',
            'evento.ficha'
        ])
            ->whereIn('idEvento', $eventosMesActual)
            ->get()
            ->sortByDesc(fn($foto) => $foto->evento->fechaEvento ?? null)
            ->values();

        return $imagenes;
    }



    public function obtenerImagenesPublicidad()
    {
        $hoy = Carbon::today();

    return Evento::with(['categoria', 'ambiente'])
        ->where('estadoEvento', 1)
        ->whereNotNull('publicidad')
        ->where('publicidad', '!=', '')
        ->whereDate('fechaEvento', '>=', $hoy)
        ->orderBy('fechaEvento', 'asc')
        ->get();
        }
        
    }
