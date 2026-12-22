@php
    $a = $h['arquitectura'];
@endphp
<div class="detalle-ancho">
    <h4>Cómo está armado</h4>
    <ol class="capas">
        @foreach ($a['capas'] as $capa => $partes)
            <li><b>{{ $capa }}</b><ul>@foreach ($partes as $parte)<li>{{ $parte }}</li>@endforeach</ul></li>
        @endforeach
    </ol>

    <h4>Por qué esta arquitectura</h4>
    @isset ($a['porque'])<p class="entrada">{{ $a['porque'] }}</p>@endisset
    @isset ($a['crecimiento'])
        <ol class="crecimiento" aria-label="Cómo creció el sistema en 2026">
            @foreach ($a['crecimiento'] as $mes => $parte)<li><span class="tenue">{{ $mes }}</span><b>{{ $parte }}</b></li>@endforeach
        </ol>
        <p class="nota">Cómo creció el sistema en 2026, sobre la misma base.</p>
    @endisset
    <dl class="razones">
        @foreach ($a['razones'] as $razon => [$icono, $texto])
            <div><x-icono :nombre="$icono" :tam="28" /><dt>{{ $razon }}</dt><dd class="tenue">{{ $texto }}</dd></div>
        @endforeach
    </dl>

    <h4><span class="total">{{ array_sum(array_column($a['tablas'], 0)) }}</span> tablas, y por qué tantas</h4>
    <p class="entrada">{{ $a['porque_tablas'] }}</p>
    <dl class="tablas" data-ver>
        @foreach ($a['tablas'] as $area => [$n, $texto])
            <div><dt>{{ $area }}</dt><dd class="cuantas"><i style="width: {{ round($n / max(array_column($a['tablas'], 0)) * 100) }}%"></i><b>{{ $n }}</b></dd><dd class="tenue">{{ $texto }}</dd></div>
        @endforeach
    </dl>
    <p class="nota">{{ $a['nota'] }}</p>
</div>
