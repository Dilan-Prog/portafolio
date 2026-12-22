<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InicioController extends Controller
{
    public function __invoke(): View
    {
        $p = config('portafolio');

        // En local se muestran los datos pendientes; fuera de local se ocultan.
        $borrador = app()->isLocal();

        foreach (['experiencia', 'estudios'] as $lista) {
            $p[$lista] = array_values(array_filter(
                $p[$lista],
                fn (array $item) => $borrador || ($item['titulo'] && $item['lugar'])
            ));
        }

        return view('inicio', [
            'p' => $p,
            'borrador' => $borrador,
            'nombreCompleto' => $p['nombre_completo'],
        ]);
    }
}
