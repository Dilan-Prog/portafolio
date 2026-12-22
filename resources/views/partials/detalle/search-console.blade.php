@php
    $semanas = App\Support\SearchConsole::semanas(resource_path('datos/'.$h['search_console']));
@endphp
@if (count($semanas) > 1)
    @php
        $medidas = ['clics' => ['Clics', 0], 'impresiones' => ['Impresiones', 0], 'posicion' => ['Posición media', 1]];
        $fechas = array_map(fn ($s) => $s['inicio']->translatedFormat('j M Y'), $semanas);
    @endphp
    <div class="detalle-ancho">
        <h4>Evolución en Search Console</h4>
        <div class="graficas">
            @foreach ($medidas as $clave => [$nombre, $decimales])
                @php
                    $valores = array_column($semanas, $clave);
                    $alReves = $clave === 'posicion';
                    $min = $alReves ? 1 : 0;
                    $max = max(max($valores), $min + 1);
                    $y = fn ($v) => round(($alReves ? ($v - $min) : ($max - $v)) / ($max - $min) * 100, 2);
                    $puntos = array_map(fn ($v, $i) => [round($i / (count($valores) - 1) * 100, 2), $y($v)], $valores, array_keys($valores));
                    $globos = array_map(fn ($p, $v, $f) => [$p[0], $p[1], number_format($v, $decimales), $f], $puntos, $valores, $fechas);
                @endphp
                <figure class="grafica" data-grafica="{{ json_encode($globos) }}">
                    <figcaption><b>{{ $nombre }}</b><span class="tenue">De {{ number_format($valores[0], $decimales) }} a {{ number_format(end($valores), $decimales) }}</span></figcaption>
                    <div class="trazo">
                        <span class="eje arriba">{{ number_format($alReves ? $min : $max) }}</span><span class="eje abajo">{{ number_format($alReves ? $max : $min) }}</span>
                        <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="{{ implode(' ', array_map(fn ($p) => $p[0].','.$p[1], $puntos)) }}"/></svg>
                        <span class="guia" hidden></span><span class="globo" hidden></span>
                    </div>
                    <p class="fechas tenue"><span>{{ $fechas[0] }}</span><span>{{ end($fechas) }}</span></p>
                </figure>
            @endforeach
        </div>
        <p class="nota">Totales por semana completa. En posición, más arriba es mejor. Fuente: Google Search Console.</p>
        <details class="datos">
            <summary>Ver los datos en tabla</summary>
            <div><table>
                <thead><tr><th scope="col">Semana del</th><th scope="col">Clics</th><th scope="col">Impresiones</th><th scope="col">Posición</th></tr></thead>
                <tbody>@foreach ($semanas as $i => $s)<tr><th scope="row">{{ $fechas[$i] }}</th><td>{{ number_format($s['clics']) }}</td><td>{{ number_format($s['impresiones']) }}</td><td>{{ number_format($s['posicion'], 1) }}</td></tr>@endforeach</tbody>
            </table></div>
        </details>
    </div>
@endif
