<?php

/*

namespace App\View\Components;

use Carbon\Carbon;
use Illuminate\View\Component;

class Calendario extends Component
{
    public $calendario;
    public $anio;
    public $mes;

    public function __construct($mes = null, $anio = null)
    {
        // Si no se proporciona mes o año, se utilizan los actuales
        $fechaActual = Carbon::now();
        $this->mes = $mes ?? $fechaActual->month;
        $this->anio = $anio ?? $fechaActual->year;

        $this->calendario = $this->generarCalendario();
    }

    private function generarCalendario()
    {
        // Crear una instancia de Carbon para el primer día del mes
        $primerDia_delMes = Carbon::createFromDate($this->anio, $this->mes, 1);
        $ultimoDia_delMes = $primerDia_delMes->copy()->endOfMonth();

        // Día de la semana en que comienza el mes (0=Domingo, 6=Sábado)
        $diaInicioSemana = $primerDia_delMes->dayOfWeek;

        // Total de días en el mes
        $diasEnElMes  = $ultimoDia_delMes->day;

        // Construir la matriz del calendario
        $calendario = [];
        $semana = [];

        // Añadir celdas vacías al inicio de la primera semana
        for ($i = 0; $i < $diaInicioSemana; $i++) {
            $semana[] = null;
        }

        // Rellenar los días del mes
        for ($i = 1; $i <= $diasEnElMes; $i++) {
            $semana[] = $i;

            // Completar una semana y agregarla al calendario
            if (count($semana) == 7) {
                $calendario[] = $semana;
                $semana = [];
            }
        }

        // Añadir celdas vacías al final de la última semana
        while (count($semana) < 7) {
            $semana[] = null;
        }
        $calendario[] = $semana;

        echo("Sería la información del calendario ". $calendario);
        return $calendario; 
    }

    public function render()
    {
        return view('components.calendario');
    }
} 


namespace App\View\Components;

use Carbon\Carbon;
use Illuminate\View\Component;

class Calendario extends Component
{
    public $anio;
    public $mes;
    public $calendario;
    public $nombreMes;
    public $mesAnterior;
    public $anioAnterior;
    public $mesSiguiente;
    public $anioSiguiente;

    public function __construct($mes = null, $anio = null)
    {
        $fecha = Carbon::now();

        $this->mes = $mes ?? $fecha->month;
        $this->anio = $anio ?? $fecha->year;

        $this->nombreMes = Carbon::createFromDate($this->anio, $this->mes, 1)->locale('es')->isoFormat('MMMM');

        // Mes anterior y siguiente para navegación
        $this->mesAnterior = Carbon::create($this->anio, $this->mes, 1)->subMonth()->month;
        $this->anioAnterior = Carbon::create($this->anio, $this->mes, 1)->subMonth()->year;

        $this->mesSiguiente = Carbon::create($this->anio, $this->mes, 1)->addMonth()->month;
        $this->anioSiguiente = Carbon::create($this->anio, $this->mes, 1)->addMonth()->year;

        // Calendario generado
        $this->calendario = $this->generarCalendario();
    }

    private function generarCalendario()
    {
        $primerDia = Carbon::createFromDate($this->anio, $this->mes, 1);
        $ultimoDia = $primerDia->copy()->endOfMonth();

        $diaInicio = $primerDia->dayOfWeekIso; // 1=lunes → 7=domingo
        $diasMes = $ultimoDia->day;

        $calendario = [];
        $semana = [];

        // Ajuste para comenzar la semana en lunes
        for ($i = 1; $i < $diaInicio; $i++) {
            $semana[] = null;
        }

        for ($dia = 1; $dia <= $diasMes; $dia++) {
            $semana[] = $dia;

            if (count($semana) == 7) {
                $calendario[] = $semana;
                $semana = [];
            }
        }

        if (count($semana) > 0) {
            while (count($semana) < 7) {
                $semana[] = null;
            }
            $calendario[] = $semana;
        }

        return $calendario;
    }

    public function render()
    {
        return view('components.calendario');
    }
}
*/


namespace App\View\Components;

use Carbon\Carbon;
use Illuminate\View\Component;

class Calendario extends Component
{
    public $calendario;
    public $anio;
    public $mes;

    public $nombreMes;
    public $mesAnterior;
    public $anioAnterior;
    public $mesSiguiente;
    public $anioSiguiente;

    public $diaActual;
    public $mesActual;
    public $anioActual;

    public function __construct($mes = null, $anio = null)
    {
        $hoy = Carbon::now();

        // Datos actuales
        $this->diaActual = $hoy->day;
        $this->mesActual = $hoy->month;
        $this->anioActual = $hoy->year;

        // Mes y año seleccionados
        $this->mes = $mes ?? $hoy->month;
        $this->anio = $anio ?? $hoy->year;

        $fecha = Carbon::create($this->anio, $this->mes, 1)->locale('es');

        // Nombre del mes
        $this->nombreMes = $fecha->isoFormat('MMMM');

        // Navegación
        $this->mesAnterior = $fecha->copy()->subMonth()->month;
        $this->anioAnterior = $fecha->copy()->subMonth()->year;

        $this->mesSiguiente = $fecha->copy()->addMonth()->month;
        $this->anioSiguiente = $fecha->copy()->addMonth()->year;

        // Generar calendario
        $this->calendario = $this->generarCalendario();
    }

    private function generarCalendario()
    {
        $primerDia = Carbon::create($this->anio, $this->mes, 1);
        $ultimoDia = $primerDia->copy()->endOfMonth();

        $diaInicio = $primerDia->dayOfWeekIso; // 1=Lun → 7=Dom
        $diasMes = $ultimoDia->day;

        $calendario = [];
        $semana = [];

        // Espacios vacíos antes del día 1
        for ($i = 1; $i < $diaInicio; $i++) {
            $semana[] = null;
        }

        // Rellenar días reales del mes
        for ($dia = 1; $dia <= $diasMes; $dia++) {
            $semana[] = $dia;

            if (count($semana) == 7) {
                $calendario[] = $semana;
                $semana = [];
            }
        }

        // Completar última semana
        if (count($semana) > 0) {
            while (count($semana) < 7) {
                $semana[] = null;
            }
            $calendario[] = $semana;
        }

        return $calendario;
    }

    public function render()
    {
        return view('components.calendario');
    }
}
