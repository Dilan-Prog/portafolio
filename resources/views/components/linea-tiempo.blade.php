@props(['items'])
<ol class="linea">
    @foreach ($items as $item)
        <li>
            <div class="caja">
                @isset ($item['periodo'])
                    <p class="periodo"><x-dato :valor="$item['periodo']" falta="PERIODO" /></p>
                @endisset
                <h3><x-dato :valor="$item['titulo']" :falta="$item['pendiente'] ?? 'TÍTULO'" /></h3>
                <p class="tenue"><x-dato :valor="$item['lugar']" falta="LUGAR" /></p>
                @isset($item['texto'])<p class="detalle">{{ $item['texto'] }}</p>@endisset
                @isset($item['etiquetas'])<p class="tenue etiquetas">{{ $item['etiquetas'] }}</p>@endisset
            </div>
        </li>
    @endforeach
</ol>
