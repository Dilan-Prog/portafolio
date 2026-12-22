@props(['termino', 'resultados'])
{{-- Resultado de Google rehecho en HTML. El sitio propio va resaltado. --}}
<div {{ $attributes->class('google') }}>
    <div class="google-barra" aria-hidden="true"><span>{{ $termino }}</span><x-icono nombre="buscar" :tam="20" /></div>
    <ol>
        @foreach ($resultados as $r)
            <li @class(['propio' => $r['propio'] ?? false])>
                <div class="google-sitio">
                    <span class="google-inicial" aria-hidden="true">{{ mb_strtoupper(mb_substr($r['sitio'], 0, 1)) }}</span>
                    <p>{{ $r['sitio'] }}<small>{{ $r['ruta'] }}</small></p>
                </div>
                <p class="google-titulo">{{ $r['titulo'] }}</p>
                <p class="google-texto">{{ $r['texto'] }}</p>
                @isset ($r['precio'])<p class="google-precio">{{ $r['precio'] }} <span>Disponible</span></p>@endisset
            </li>
        @endforeach
    </ol>
</div>
