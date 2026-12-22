<section id="proyectos" aria-labelledby="t-proyectos" data-seccion>
    <h2 id="t-proyectos">Proyectos</h2>
    <div class="filtros con-js" role="group" aria-label="Filtrar proyectos">
        @foreach ($p['filtros'] as $id => $texto)
            <button type="button" data-filtro="{{ $id }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $texto }}</button>
        @endforeach
    </div>
    <p class="solo-lector" role="status" data-conteo></p>
    <div class="proyectos">
        @foreach ($p['proyectos'] as $proyecto)
            <article @class(['caja', 'proyecto', 'destacado' => $proyecto['destacado'] ?? false]) data-tipos="{{ implode(' ', $proyecto['tipos']) }}">
                @if ($proyecto['portada'] ?? null)
                    <img class="portada" src="{{ asset('img/proyectos/'.$proyecto['portada']) }}" width="1440" height="900" alt="" loading="lazy">
                @else
                    <div class="arte arte-{{ $proyecto['arte'] }}" aria-hidden="true">@include('partials.arte.'.$proyecto['arte'])</div>
                @endif
                <div class="proyecto-texto">
                    <h3><a href="{{ route('proyecto', $proyecto['slug']) }}" target="_blank">{{ $proyecto['titulo'] }}<span class="solo-lector"> (se abre en otra pestaña)</span></a></h3>
                    <p class="tenue">{{ $proyecto['texto'] }}</p>
                    <p class="tecnologias">{{ $proyecto['tecnologias'] }}</p>
                    <p class="ver" aria-hidden="true">Ver proyecto</p>
                </div>
            </article>
        @endforeach
    </div>
    <p class="nota">La imagen de la app móvil es una recreación con datos de ejemplo. Cada proyecto se abre en otra pestaña.</p>
</section>
