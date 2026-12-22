<section id="acerca" class="acerca" data-seccion>
    <div class="acerca-texto">
        <h1>Hola, soy <span>{{ $p['nombre'] }}</span></h1>
        <p class="entrada">{{ $p['presentacion'] }}</p>
        <ul class="trayectoria">
            @foreach ($p['trayectoria'] as $area => $desde)
                <li><b>+{{ (int) \Illuminate\Support\Carbon::parse($desde)->diffInYears(now()) }} años</b><span class="tenue">{{ $area }}</span></li>
            @endforeach
        </ul>
        <div class="grupos">
            @foreach ($p['habilidades'] as $grupo => $lista)
                <div>
                    <span class="tenue">{{ $grupo }}</span>
                    <ul>@foreach ($lista as $habilidad)<li>{{ $habilidad }}</li>@endforeach</ul>
                </div>
            @endforeach
        </div>
        <div class="botones">
            <a class="boton lleno" href="#proyectos">Ver proyectos</a>
            <a class="boton" href="#contacto">Hablemos</a>
        </div>
    </div>
    @if ($borrador || $p['foto'] || $p['ciudad'] || $p['modalidad'] || $p['busco'])
        <div class="caja perfil">
            @if ($p['foto'])
                <img src="{{ asset($p['foto']) }}" alt="Retrato de {{ $nombreCompleto }}" width="336" height="336">
            @elseif ($borrador)
                <div class="sin-foto pendiente">[TU FOTO]</div>
            @endif
            <x-ficha :datos="['Ubicación' => [$p['ciudad'], 'CIUDAD'], 'Modalidad' => [$p['modalidad'], 'REMOTO O PRESENCIAL'], 'Viajar' => [$p['viajar'], 'DISPONIBILIDAD PARA VIAJAR'], 'Busco' => [$p['busco'], 'PUESTO'], 'Teléfono' => [$p['telefono'], 'TELÉFONO', 'tel:+52'.preg_replace('/\D/', '', (string) $p['telefono'])], 'Correo' => [$p['correo'], 'CORREO', 'mailto:'.$p['correo']]]" />
        </div>
    @endif
</section>
