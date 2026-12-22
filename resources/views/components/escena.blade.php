{{-- Escena visual de una habilidad. $tipo elige el dibujo y $datos trae su contenido desde config/portafolio.php --}}
@props(['tipo', 'datos'])
<div class="escena escena-{{ $tipo }}" aria-hidden="true" data-ver>
    @switch($tipo)
        @case('modulos')
            @foreach ($datos as $texto => $icono)
                <span class="modulo"><x-icono :nombre="$icono" :tam="26" />{{ $texto }}</span>
            @endforeach
            @break
        @case('estados')
            @foreach ($datos as $texto => [$icono, $estado])
                <p class="fila"><x-icono :nombre="$icono" :tam="22" /><span>{{ $texto }}</span><b>{{ $estado }}</b></p>
            @endforeach
            @break
        @case('lienzo')
            <span class="nodo">{{ $datos[0] }}</span>
            <span class="nodo pregunta">{{ $datos[1] }}</span>
            <span class="ramas"><span class="nodo"><b>Sí</b>{{ $datos[2] }}</span><span class="nodo"><b>No</b>{{ $datos[3] }}</span></span>
            @break
        @case('barras')
            @foreach ($datos as $texto => [$valor, $ancho])
                <p class="barra"><span>{{ $texto }}</span><b>{{ $valor }}</b><i style="width: {{ $ancho }}%"></i></p>
            @endforeach
            @break
        @case('resultado')
            <span class="buscador"><x-icono nombre="buscar" :tam="20" />{{ $datos['busqueda'] }}</span>
            <div class="papel"><small>{{ $datos['sitio'] }}</small><b class="azul">{{ $datos['titulo'] }}</b><span>{{ $datos['texto'] }}</span></div>
            @break
        @case('recibo')
            <div class="papel">
                <b>{{ $datos['titulo'] }}</b>
                @foreach ($datos['filas'] as $texto => $valor)<p><span>{{ $texto }}</span><b>{{ $valor }}</b></p>@endforeach
                @isset ($datos['sello'])<span class="sello">{{ $datos['sello'] }}</span>@endisset
                @isset ($datos['logos'])<span class="logos">@foreach ($datos['logos'] as $marca => [$archivo, $ancho, $alto])<img src="{{ asset('img/pagos/'.$archivo) }}" width="{{ $ancho }}" height="{{ $alto }}" alt="{{ $marca }}">@endforeach</span>@endisset
            </div>
            @break
        @case('pantallas')
            <div class="tableta"><div><b>Reportes</b><i></i><i class="activo"></i><i></i><i></i></div><div><b>Reporte 104</b><i class="foto"></i><i></i><i></i></div></div>
            <div class="movil"><b>Reportes</b><i></i><i class="activo"></i><i></i><i></i></div>
            @break
        @case('codigo')
            <pre>{{ $datos }}</pre>
            @break
        @case('pulso')
            <div class="signos">@foreach ($datos as $texto => $valor)<span>{{ $texto }}<b>{{ $valor }}</b></span>@endforeach</div>
            <svg viewBox="0 0 600 100" preserveAspectRatio="xMidYMid slice"><path pathLength="100" d="M0 60h60l12-8 12 8h20l10-48 14 80 10-32h30q20-24 40 0h52l12-8 12 8h20l10-48 14 80 10-32h30q20-24 40 0h52l12-8 12 8h20l10-48 14 80 10-32h26"/></svg>
            @break
        @case('puntos')
            <b class="cifra">{{ $datos }}</b><span class="malla">@for ($i = 0; $i < 90; $i++)<i></i>@endfor</span>
            @break
        @case('fotos')
            @foreach ($datos as $archivo)<img src="{{ asset('img/proyectos/'.$archivo) }}" width="1440" height="900" alt="" loading="lazy">@endforeach
            @break
    @endswitch
</div>
