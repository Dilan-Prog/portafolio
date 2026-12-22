<div class="detalle-ancho">
    @isset ($h['evolucion'])
        <h4>{{ $h['evolucion']['titulo'] }}</h4>
        <p class="entrada">{{ $h['evolucion']['texto'] }}</p>
        <dl class="cifras">
            @foreach ($h['evolucion']['cifras'] as $nombre => $valor)<div><dt class="tenue">{{ $nombre }}</dt><dd>{{ $valor }}</dd></div>@endforeach
        </dl>
        <a @class(['antes-despues', 'con-marca' => isset($h['evolucion']['marca'])]) href="{{ asset('img/seo/'.$h['evolucion']['imagen']) }}" target="_blank" @isset ($h['evolucion']['marca']) style="--x: {{ $h['evolucion']['marca'] }}%" @endisset>
            @isset ($h['evolucion']['marca'])<span class="marca">{{ $h['evolucion']['marca_texto'] }}</span>@endisset
            <span class="lienzo-grafica"><img src="{{ asset('img/seo/'.$h['evolucion']['imagen']) }}" width="1440" height="{{ $h['evolucion']['alto'] }}" alt="{{ $h['evolucion']['alt'] }} (abre la imagen completa)" loading="lazy"></span>
            <img class="logo-fuente" src="{{ asset('img/seo/google-search-console.png') }}" width="276" height="40" alt="Fuente: Google Search Console" loading="lazy">
        </a>
        <p class="nota">{{ $h['evolucion']['nota'] }}</p>
    @endisset
    @isset ($h['busquedas'])
    <h4>Búsquedas donde ya aparece</h4>
    <div class="busquedas">
        @foreach ($h['busquedas'] as $b)
            <article>
                <div class="busqueda-titulo">
                    <h5>{{ $b['termino'] }}</h5>
                    <p class="lugar"><b>{{ $b['destacado'][0] }}</b> {{ $b['destacado'][1] }}</p>
                </div>
                <p class="tenue">{{ $b['texto'] }}</p>
                <x-resultado-google :termino="$b['termino']" :resultados="$b['resultados']" />
                <p class="nota nota-captura">Resultado recreado. <a href="{{ asset('img/seo/'.$b['imagen'].'-google.webp') }}" target="_blank">Ver la captura original<span class="solo-lector"> de {{ $b['termino'] }}</span></a></p>
                @isset ($b['cifras'])
                <dl class="cifras">
                    @foreach ($b['cifras'] as $nombre => $valor)<div><dt class="tenue">{{ $nombre }}</dt><dd>{{ $valor }}</dd></div>@endforeach
                </dl>
                <a class="de-search-console" href="{{ asset('img/seo/'.$b['imagen'].'-grafica.webp') }}" target="_blank"><img src="{{ asset('img/seo/'.$b['imagen'].'-grafica.webp') }}" width="1440" height="{{ $b['alto_grafica'] ?? 305 }}" alt="Gráfica de Search Console de {{ $b['termino'] }}, {{ $b['periodo'] }} (abre la imagen completa)" loading="lazy"><img class="logo-fuente" src="{{ asset('img/seo/google-search-console.png') }}" width="276" height="40" alt="Fuente: Google Search Console" loading="lazy"></a>
                <p class="nota">{{ $b['colores'] }} Search Console, {{ $b['periodo'] }}.</p>
                @endisset
            </article>
        @endforeach
    </div>
    <p class="nota">Resultados vistos en Google el 22 de diciembre de 2026. El lugar cambia según la persona, la ubicación y la fecha.</p>
    @endisset
</div>
@isset ($h['search_console'])
    @include('partials.detalle.search-console')
@endisset
