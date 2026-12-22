<section aria-labelledby="t-recorrido" data-recorrido>
    <h2 id="t-recorrido">De la búsqueda a la venta</h2>
    <p class="entrada">Como programo y también hago marketing, puedo seguir a un cliente en todo el camino.<span class="con-js"> Elige un paso.</span></p>
    <div class="pasos con-js" role="group" aria-label="Pasos del recorrido">
        @foreach ($p['recorrido'] as $r)
            <button type="button" data-paso="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $loop->iteration }}. {{ $r['paso'] }}</button>
        @endforeach
    </div>
    <div class="caja recorrido">
        <div aria-live="polite">
            @foreach ($p['recorrido'] as $r)
                <div class="panel" data-panel>
                    <h3>{{ $r['titulo'] }}</h3>
                    <div class="lado"><x-icono nombre="grafica" tam="22" /><p><b>Marketing</b>{{ $r['marketing'] }}</p></div>
                    <div class="lado"><x-icono nombre="ventana" tam="22" /><p><b>Desarrollo</b>{{ $r['desarrollo'] }}</p></div>
                </div>
            @endforeach
        </div>
        <div class="historial">
            <h3>Historial del cliente</h3>
            <dl>
                @foreach ($p['recorrido'] as $r)
                    <div data-fila><dt>{{ $r['campo'] }}</dt><dd data-valor="{{ $r['valor'] }}">{{ $r['valor'] }}</dd></div>
                @endforeach
            </dl>
        </div>
    </div>
    <p class="nota">Ejemplo con datos ficticios. Programé este seguimiento de anuncios en el sistema de Equiterm.</p>

    <h3 class="subtitulo">También construyo</h3>
    <div class="servicios">
        @foreach ($p['servicios'] as $s)
            <div class="caja"><x-icono :nombre="$s['icono']" tam="30" /><h4>{{ $s['titulo'] }}</h4><p class="tenue">{{ $s['texto'] }}</p></div>
        @endforeach
    </div>
</section>
