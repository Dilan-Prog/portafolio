<aside class="lateral">
    <div class="identidad">
        @if ($p['foto_chica'])
            <img class="inicial" src="{{ asset($p['foto_chica']) }}" width="256" height="256" alt="">
        @else
            <div class="inicial" aria-hidden="true">{{ mb_substr($p['nombre'], 0, 1) }}</div>
        @endif
        <div>
            <p class="nombre">{{ $nombreCompleto }}</p>
            <p class="rol">{{ $p['rol'] }}</p>
        </div>
        <button class="abrir-menu" type="button" aria-expanded="false" aria-controls="menu">Menú</button>
    </div>
    <div class="menu" id="menu">
        <nav aria-label="Principal">
            <a href="{{ route('inicio') }}#acerca" @if (($actual ?? 'acerca') === 'acerca') aria-current="true" @endif><x-icono nombre="persona" />Acerca</a>
            <a href="{{ route('inicio') }}#proyectos" @if (($actual ?? '') === 'proyectos') aria-current="true" @endif><x-icono nombre="carpeta" />Proyectos</a>
            <a href="{{ route('inicio') }}#experiencia"><x-icono nombre="hoja" />Experiencia</a>
            <a href="{{ route('inicio') }}#contacto"><x-icono nombre="sobre" />Contacto</a>
        </nav>
        <div class="acciones">
            <a class="boton lleno" href="{{ route('inicio') }}#contacto">Contáctame</a>
            @if ($p['cv'])
                <a class="boton" href="{{ asset($p['cv']).'?v='.filemtime(public_path($p['cv'])) }}" download>Descargar CV</a>
            @elseif ($borrador)
                <span class="boton pendiente">[CV EN PDF]</span>
            @endif
        </div>
        <p class="redes">
            @foreach (['linkedin' => 'LinkedIn', 'github' => 'GitHub'] as $red => $texto)
                @if ($p[$red])
                    <a href="{{ $p[$red] }}" rel="me noopener" target="_blank">{{ $texto }}</a>
                @elseif ($borrador)
                    <span class="pendiente">[{{ mb_strtoupper($texto) }}]</span>
                @endif
            @endforeach
        </p>
    </div>
</aside>
