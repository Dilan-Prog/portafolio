<section id="experiencia" aria-labelledby="t-experiencia" data-seccion>
    <h2 id="t-experiencia">Experiencia y estudios</h2>
    <div class="lineas">
        @if ($p['experiencia'])
            <x-linea-tiempo :items="$p['experiencia']" />
        @endif
        @if ($p['estudios'])
            <x-linea-tiempo :items="$p['estudios']" />
        @endif
    </div>
</section>
