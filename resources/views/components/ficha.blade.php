@props(['datos'])
<dl class="ficha">
    @foreach ($datos as $campo => $dato)
        @php
            [$valor, $falta] = $dato;
            $enlace = $valor ? ($dato[2] ?? null) : null;
        @endphp
        @if ($valor || app()->isLocal())
            <div><dt>{{ $campo }}</dt><dd>@if ($enlace)<a href="{{ $enlace }}">{{ $valor }}</a>@else<x-dato :valor="$valor" :falta="$falta" />@endif</dd></div>
        @endif
    @endforeach
</dl>
