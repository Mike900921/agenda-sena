

{{--<nav class="bg-gray-200 w-1/4 p-4">

    <div class="container mx-1 px-1">
        <div class="border rounded-lg p-4 bg-gray-50">
            <div class="border rounded-lg p-4">
                <h1 class="text-3xl font-bold text-center ">{{ \Carbon\Carbon::now()->locale('es')->monthName }}</h1>
            </div>

            <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow-md table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th>Dom</th>
                        <th>Lun</th>
                        <th>Mar</th>
                        <th>Mié</th>
                        <th>Jue</th>
                        <th>Vie</th>
                        <th>Sáb</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach ($calendario as $semana)
                        <tr>
                            @foreach ($semana as $dia)
                                <td class="py-4 px-4 text-center border border-gray-300 text-zinc-950">
                                    {{ $dia ? $dia : '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</nav>--}}

<nav class="bg-white w-full p-4">

    <div class="border rounded-xl p-4 shadow-md bg-gray-50">

        {{-- Barra superior con navegación --}}
        <div class="flex items-center justify-between mb-4">
            <a href="?mes={{ $mesAnterior }}&anio={{ $anioAnterior }}"
               class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm">
                ◀
            </a>

            <h1 class="text-2xl font-bold text-center capitalize">
                {{ $nombreMes }} {{ $anio }}
            </h1>

            <a href="?mes={{ $mesSiguiente }}&anio={{ $anioSiguiente }}"
               class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm">
                ▶
            </a>
        </div>

        {{-- Tabla del calendario --}}
        <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow-sm table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm">
                    <th class="py-2">Lun</th>
                    <th class="py-2">Mar</th>
                    <th class="py-2">Mié</th>
                    <th class="py-2">Jue</th>
                    <th class="py-2">Vie</th>
                    <th class="py-2">Sáb</th>
                    <th class="py-2">Dom</th>
                </tr>
            </thead>

            <tbody class="text-gray-700 text-sm">
                @foreach ($calendario as $semana)
                    <tr>
                        @foreach ($semana as $dia)
                            @php
                                $esHoy = $dia &&
                                    $dia == $diaActual &&
                                    $mes == $mesActual &&
                                    $anio == $anioActual;
                            @endphp

                            <td class="py-3 px-3 text-center border
                                       {{ $esHoy ? 'bg-blue-500 text-white font-bold rounded-full' : '' }}">
                                {{ $dia ?: '' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</nav>
