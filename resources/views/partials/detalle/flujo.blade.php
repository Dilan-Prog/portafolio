@php $f = $h['flujo']; @endphp
<div class="detalle-ancho">
    <h4>{{ $f['titulo'] }}</h4>
    <p class="entrada">{{ $f['texto'] }}</p>
    <ol class="flujo">
        @foreach ($f['pasos'] as $n)
            <li class="t-{{ $n[0] }}">
                <div class="nodo"><x-icono :nombre="$n[1]" :tam="24" /><b>{{ $n[2] }}</b></div>
                @isset ($n[3])<p class="salida">{{ $n[3] }}</p>@endisset
            </li>
        @endforeach
    </ol>
    @isset ($f['cifras'])
        <dl class="cifras">
            @foreach ($f['cifras'] as $nombre => $valor)<div><dt class="tenue">{{ $nombre }}</dt><dd>{{ $valor }}</dd></div>@endforeach
        </dl>
    @endisset
    @isset ($f['partes'])
        <h4>{{ $f['partes_titulo'] }}</h4>
        <ul class="flujo-partes">
            @foreach ($f['partes'] as $nombre => [$icono, $texto])
                <li><x-icono :nombre="$icono" :tam="24" /><div><b>{{ $nombre }}</b><p class="tenue">{{ $texto }}</p></div></li>
            @endforeach
        </ul>
    @endisset
    <p class="nota">{{ $f['nota'] }}</p>
</div>
