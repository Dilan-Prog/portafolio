@extends('layouts.app')

@section('titulo', $nombreCompleto.' | Ingeniero full stack, SEO y SEM')
@section('descripcion', $p['descripcion'])

@push('cabeza')
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $nombreCompleto,
        'url' => route('inicio'),
        'description' => $p['descripcion'],
        'image' => $p['foto'] ? asset($p['foto']) : null,
        'knowsAbout' => array_merge(...array_values($p['habilidades'])),
        'sameAs' => array_values(array_filter([$p['linkedin'], $p['github']])),
    ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('cuerpo')
    <div class="pagina">
        @include('partials.lateral')
        <main id="contenido" tabindex="-1">
            @include('partials.acerca')
            @include('partials.recorrido')
            @include('partials.proyectos')
            @include('partials.experiencia')
            @include('partials.habilidades')
            @include('partials.cualidades')
            @include('partials.preguntas')
            @include('partials.contacto')
            <footer class="pie">{{ $nombreCompleto }}, {{ now()->year }}.</footer>
        </main>
    </div>
@endsection
