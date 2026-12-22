<section aria-labelledby="t-usos">
    <h2 id="t-usos">Dónde he usado cada habilidad</h2>
    <dl class="usos">
        @foreach ($p['usos'] as $habilidad => $uso)
            <div><dt>{{ $habilidad }}</dt><dd class="tenue">{{ $uso }}</dd></div>
        @endforeach
    </dl>
</section>
