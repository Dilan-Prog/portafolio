<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProyectoController extends Controller
{
    public function __invoke(string $slug): View
    {
        $p = config('portafolio');
        $proyecto = collect($p['proyectos'])->firstWhere('slug', $slug);

        abort_unless($proyecto, 404);

        return view('proyecto', [
            'p' => $p,
            'proyecto' => $proyecto,
            'otros' => array_filter($p['proyectos'], fn (array $otro) => $otro['slug'] !== $slug),
            'borrador' => app()->isLocal(),
            'nombreCompleto' => $p['nombre_completo'],
        ]);
    }
}
