@php
    $numero = preg_replace('/\D/', '', (string) $p['telefono']);
    $vias = array_filter([
        'WhatsApp' => $numero ? ['whatsapp', $p['telefono'], 'https://wa.me/52'.$numero.'?text='.rawurlencode('Hola, Dilan. Vi tu portafolio y me gustaría platicar contigo.')] : null,
        'Correo' => $p['correo'] ? ['sobre', $p['correo'], 'mailto:'.$p['correo'].'?subject='.rawurlencode('Vi tu portafolio')] : null,
        'Llamada' => $numero ? ['telefono', $p['telefono'], 'tel:+52'.$numero] : null,
        'Currículum' => $p['cv'] ? ['hoja', 'Descargar PDF', asset($p['cv']).'?v='.filemtime(public_path($p['cv']))] : null,
    ]);
@endphp
<section id="contacto" class="contacto" aria-labelledby="t-contacto" data-seccion>
    <div class="contacto-texto">
        <h2 id="t-contacto">¿Tienes una vacante? <span>Platiquemos</span></h2>
        <p class="entrada">Busco trabajo como {{ $p['busco'] }}. Cuéntame qué necesita tu equipo.</p>
        <p class="contacto-lugar">{{ $p['ciudad'] }}. Modalidad {{ mb_strtolower($p['modalidad']) }}.@if ($p['viajar']) Con disponibilidad para viajar.@endif</p>
    </div>
    <ul class="vias">
        @foreach ($vias as $via => [$icono, $valor, $url])
            <li><a @class(['via', 'principal' => $loop->first]) href="{{ $url }}" @if ($via === 'WhatsApp') target="_blank" rel="noopener" @endif @if ($via === 'Currículum') download @endif>
                <x-icono :nombre="$icono" :tam="26" />
                <span><b>{{ $via }}</b><span>{{ $valor }}</span></span>
            </a></li>
        @endforeach
    </ul>
</section>
