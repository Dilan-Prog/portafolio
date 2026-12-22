<section aria-labelledby="t-preguntas">
    <h2 id="t-preguntas">Preguntas frecuentes</h2>
    <div class="preguntas">
        @foreach ($p['preguntas'] as $pregunta => $respuesta)
            <details @if ($loop->first) open @endif>
                <summary>{{ $pregunta }}</summary>
                <p class="tenue">{{ $respuesta }}</p>
            </details>
        @endforeach
    </div>
</section>
