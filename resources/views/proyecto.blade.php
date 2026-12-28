@extends('layouts.app')

@section('titulo', $proyecto['titulo'].' | '.$nombreCompleto)
@section('descripcion', $proyecto['texto'])

@section('cuerpo')
    <div class="pagina">
        @include('partials.lateral', ['actual' => 'proyectos'])
        <main id="contenido" class="caso" tabindex="-1">
            <x-migas :ruta="['Inicio' => route('inicio'), 'Proyectos' => route('inicio').'#proyectos', $proyecto['titulo'] => null]" />
            <h1>{{ $proyecto['titulo'] }}</h1>
            <p class="entrada">{{ $proyecto['resumen'] }}</p>
            <p class="tecnologias">{{ $proyecto['tecnologias'] }}</p>
            @if ($proyecto['enlaces'] ?? [])
                <div class="botones">
                    @foreach ($proyecto['enlaces'] as $texto => $url)
                        <a @class(['boton', 'lleno' => $loop->first]) href="{{ $url }}" target="_blank" rel="noopener">{{ $texto }}<span class="solo-lector"> (se abre en otra pestaña)</span></a>
                    @endforeach
                </div>
            @endif

            @forelse ($proyecto['capturas'] ?? [] as $captura)
                @if ($loop->first)<div class="capturas">@endif
                <figure>
                    <img class="caja" src="{{ asset('img/proyectos/'.$captura['archivo']) }}" width="{{ $captura['ancho'] ?? 1440 }}" height="{{ $captura['alto'] ?? 900 }}" alt="{{ $captura['alt'] }}">
                    <figcaption class="nota">{{ $captura['alt'] }}</figcaption>
                </figure>
                @if ($loop->last)</div>@endif
            @empty
                <div class="caja arte arte-{{ $proyecto['arte'] }}" aria-hidden="true">@include('partials.arte.'.$proyecto['arte'])</div>
                <p class="nota">Recreación con datos de ejemplo.</p>
            @endforelse

            <section aria-labelledby="t-mapa">
                <h2 id="t-mapa">{{ $proyecto['mapa']['titulo'] }}</h2>
                <ol class="mapa" data-ver>
                    @foreach ($proyecto['mapa']['pasos'] as $paso => $icono)
                        <li style="--n: {{ $loop->index }}"><span class="punto"><x-icono :nombre="$icono" :tam="30" /></span><b>{{ $paso }}</b></li>
                    @endforeach
                </ol>
                @isset ($proyecto['mapa']['cierre'])
                    <p class="cierre"><x-icono nombre="regreso" :tam="24" />{{ $proyecto['mapa']['cierre'] }}</p>
                @endisset
            </section>

            @isset ($proyecto['maqueta'])
                <section aria-labelledby="t-maqueta">
                    <h2 id="t-maqueta">{{ $proyecto['maqueta']['titulo'] }}</h2>
                    <p class="entrada">{{ $proyecto['maqueta']['texto'] }}</p>
                    <ul class="maqueta">
                        @foreach ($proyecto['maqueta']['pantallas'] as $pantalla => [$archivo, $texto])
                            <li>
                                <img src="{{ asset('img/app/'.$archivo.'.webp') }}" width="615" height="1296" loading="lazy" alt="Pantalla {{ $pantalla }} de la app">
                                <b>{{ $pantalla }}</b>
                                <span class="tenue">{{ $texto }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="nota">{{ $proyecto['maqueta']['nota'] }}</p>
                </section>
            @endisset

            @isset ($proyecto['metodologia'])
                <section aria-labelledby="t-metodologia">
                    <h2 id="t-metodologia">{{ $proyecto['metodologia']['titulo'] }}</h2>
                    <p class="entrada">{{ $proyecto['metodologia']['texto'] }}</p>
                    <ol class="metodologia">
                        @foreach ($proyecto['metodologia']['pasos'] as $paso => $texto)
                            <li class="caja"><span aria-hidden="true">{{ $loop->iteration }}</span><div><h3>{{ $paso }}</h3><p class="tenue">{{ $texto }}</p></div></li>
                        @endforeach
                    </ol>
                </section>
            @endisset

            @isset ($proyecto['interfaz'])
                <section aria-labelledby="t-interfaz">
                    <h2 id="t-interfaz">{{ $proyecto['interfaz']['titulo'] }}</h2>
                    <p class="entrada">{{ $proyecto['interfaz']['texto'] }}</p>
                    <div class="capturas">
                        @foreach ($proyecto['interfaz']['capturas'] as $captura)
                            <figure>
                                <a href="{{ asset('img/proyectos/'.$captura['archivo']) }}" target="_blank"><img class="caja" src="{{ asset('img/proyectos/'.$captura['archivo']) }}" width="{{ $captura['ancho'] }}" height="{{ $captura['alto'] }}" loading="lazy" alt="{{ $captura['alt'] }} (abre la imagen completa)"></a>
                                <figcaption class="nota">{{ $captura['alt'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                    <div class="decisiones">
                        @foreach ($proyecto['interfaz']['puntos'] as $punto => [$icono, $texto])
                            <article class="caja"><x-icono :nombre="$icono" :tam="28" /><h3>{{ $punto }}</h3><p class="tenue">{{ $texto }}</p></article>
                        @endforeach
                    </div>
                    <p class="nota">{{ $proyecto['interfaz']['nota'] }}</p>
                </section>
            @endisset

            @foreach ($proyecto['decisiones'] ?? [] as $titulo => $puntos)
                <section aria-labelledby="t-decision-{{ $loop->index }}">
                    <h2 id="t-decision-{{ $loop->index }}">{{ $titulo }}</h2>
                    <div class="decisiones">
                        @foreach ($puntos as $punto => [$icono, $texto])
                            <article class="caja"><x-icono :nombre="$icono" :tam="28" /><h3>{{ $punto }}</h3><p class="tenue">{{ $texto }}</p></article>
                        @endforeach
                    </div>
                </section>
            @endforeach

            @if (isset($proyecto['tendencia']) && ($borrador || $proyecto['tendencia']['publicar']))
                <section aria-labelledby="t-tendencia">
                    <h2 id="t-tendencia">{{ $proyecto['tendencia']['titulo'] }}</h2>
                    <p class="entrada">{{ $proyecto['tendencia']['texto'] }}</p>
                    @unless ($proyecto['tendencia']['publicar'])<p class="nota pendiente">[SOLO EN TU COMPUTADORA: FALTA AUTORIZACIÓN PARA PUBLICARLA]</p>@endunless
                    <figure class="tendencia">
                        <p><span class="clics">Clics</span><span class="impresiones">Impresiones</span></p>
                        <img src="{{ asset('img/seo/'.$proyecto['tendencia']['imagen']) }}" width="1344" height="238" loading="lazy" alt="{{ $proyecto['tendencia']['alt'] }}">
                        <p class="periodo"><span>{{ $proyecto['tendencia']['periodo'][0] }}</span><span>{{ $proyecto['tendencia']['periodo'][1] }}</span></p>
                    </figure>
                    <p class="nota">{{ $proyecto['tendencia']['nota'] }}</p>
                </section>
            @endif

            <section aria-labelledby="t-habilidades">
                <h2 id="t-habilidades">Mis habilidades en este proyecto</h2>
                <div @class(['escenas', 'de-tres' => collect($proyecto['habilidades'])->reject(fn ($h) => isset($h['detalle']))->count() === 3])>
                    @foreach ($proyecto['habilidades'] as $habilidad => $h)
                        <article @class(['caja', 'amplia' => isset($h['detalle']) || ($h['amplia'] ?? false)])>
                            @isset ($h['escena'])<x-escena :tipo="$h['escena']" :datos="$h['datos']" />@endisset
                            <h3>{{ $habilidad }}</h3>
                            <p class="tenue">{{ $h['texto'] }}</p>
                            @isset ($h['detalle'])
                                @include('partials.detalle.'.$h['detalle'])
                            @endisset
                        </article>
                    @endforeach
                </div>
                <p class="nota">Las ilustraciones usan datos ficticios.</p>
                @isset ($proyecto['nota'])<p class="nota">{{ $proyecto['nota'] }}</p>@endisset
            </section>

            <section aria-labelledby="t-otros">
                <h2 id="t-otros">Otros proyectos</h2>
                <ul class="otros">
                    @foreach ($otros as $otro)
                        <li><a class="caja" href="{{ route('proyecto', $otro['slug']) }}"><b>{{ $otro['titulo'] }}</b><span class="tenue">{{ $otro['tecnologias'] }}</span></a></li>
                    @endforeach
                </ul>
            </section>
            <footer class="pie">{{ $nombreCompleto }}, {{ now()->year }}.</footer>
        </main>
    </div>
@endsection
