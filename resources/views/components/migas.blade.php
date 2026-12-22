{{-- Migas de pan. $ruta es texto => enlace; la página actual va al final, sin enlace --}}
@props(['ruta'])
@php
    $lista = [];
    foreach ($ruta as $texto => $url) {
        $lista[] = ['@type' => 'ListItem', 'position' => count($lista) + 1, 'name' => $texto, 'item' => $url ?? url()->current()];
    }
    $datos = json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $lista], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
@endphp
<nav class="migas" aria-label="Migas de pan">
    <ol>
        @foreach ($ruta as $texto => $url)
            <li>@if ($url)<a href="{{ $url }}">{{ $texto }}</a>@else<span aria-current="page">{{ $texto }}</span>@endif</li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">{!! $datos !!}</script>
