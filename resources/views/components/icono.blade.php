@props(['nombre', 'tam' => 20])
@php
$trazos = [
    'persona' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>',
    'hoja' => '<path d="M6 3h8l4 4v14H6z"/><path d="M9 12h6M9 16h6"/>',
    'carpeta' => '<path d="M3 6h6l2 3h10v10H3z"/>',
    'sobre' => '<path d="M3 6h18v12H3z"/><path d="M3 7l9 7 9-7"/>',
    'ventana' => '<path d="M3 5h18v14H3z"/><path d="M3 9h18"/>',
    'telefono' => '<path d="M7 2h10v20H7z"/><path d="M11 18h2"/>',
    'flujo' => '<path d="M3 9h6v6H3zM15 3h6v6h-6zM15 15h6v6h-6z"/><path d="M9 12h3V6h3M12 12v6h3"/>',
    'grafica' => '<path d="M4 4v16h16"/><path d="M8 15l4-5 3 3 5-7"/>',
    'buscar' => '<circle cx="11" cy="11" r="7"/><path d="M16 16l5 5"/>',
    'dinero' => '<circle cx="12" cy="12" r="9"/><path d="M15 8.500c-1-1-5.500-1.500-5.500 1s5.500 1.500 5.500 4.500-5 2-6 1M12 6v12"/>',
    'caja' => '<path d="M3 8l9-5 9 5v9l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v9"/>',
    'fabrica' => '<path d="M3 21V10l6 4v-4l6 4V4h6v17z"/><path d="M7 17h2M13 17h2"/>',
    'llave' => '<path d="M14 7a5 5 0 0 1 6-4l-3 3 1 2 3 0a5 5 0 0 1-7 5l-7 8-3-3 8-7a5 5 0 0 1 2-4z"/>',
    'reloj' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/>',
    'whatsapp' => '<path d="M3 21l1.500-5A9 9 0 1 1 8 19.500z"/><path d="M9 8c-1 3 4 8 7 7l.5-2-2-1-1.500 1c-1-.5-2-1.500-2.500-2.500l1-1.500-1-2z"/>',
    'chat' => '<path d="M4 4h16v12H10l-5 5v-5H4z"/><path d="M8 9h8M8 12h5"/>',
    'camara' => '<path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/>',
    'senal' => '<path d="M3 9a13 13 0 0 1 18 0M6 13a8 8 0 0 1 12 0M9 17a4 4 0 0 1 6 0"/><path d="M12 20h.01"/>',
    'lapiz' => '<path d="M4 20l1-5L16 4l4 4L9 19z"/><path d="M13 7l4 4"/>',
    'escudo' => '<path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
    'carrito' => '<path d="M2 4h3l3 11h10l3-8H6"/><circle cx="9" cy="19" r="1.500"/><circle cx="17" cy="19" r="1.500"/>',
    'tarjeta' => '<path d="M3 5h18v14H3z"/><path d="M3 10h18M7 15h4"/>',
    'corazon' => '<path d="M12 20C5 15 3 12 3 8.500A4.500 4.500 0 0 1 12 7a4.500 4.500 0 0 1 9 1.500C21 12 19 15 12 20z"/>',
    'campana' => '<path d="M5 17h14l-2-3V10a5 5 0 0 0-10 0v4z"/><path d="M10 20h4"/>',
    'cama' => '<path d="M3 5v15M3 16h18v4M21 16v-4H3"/><path d="M6 12V9h5v3"/>',
    'rombo' => '<path d="M12 3l9 9-9 9-9-9z"/><path d="M12 8v5M12 16h.01"/>',
    'tabla' => '<path d="M3 5h18v14H3z"/><path d="M3 10h18M3 14.500h18M10 5v14"/>',
    'regreso' => '<path d="M9 5L4 10l5 5"/><path d="M4 10h10a6 6 0 0 1 6 6v3"/>',
];
@endphp
<svg {{ $attributes->class('icono') }} width="{{ $tam }}" height="{{ $tam }}" viewBox="0 0 24 24" aria-hidden="true">{!! $trazos[$nombre] !!}</svg>
