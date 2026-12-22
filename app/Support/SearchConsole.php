<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/** Lee el archivo "Gráfico.csv" que exporta Search Console y lo agrupa por semanas completas. */
class SearchConsole
{
    /** @return array<int, array{inicio: CarbonImmutable, clics: int, impresiones: int, posicion: float}> */
    public static function semanas(string $ruta): array
    {
        if (! is_file($ruta)) {
            return [];
        }

        $semanas = [];
        $archivo = fopen($ruta, 'r');

        while (($fila = fgetcsv($archivo)) !== false) {
            // Fecha, clics, impresiones, CTR y posición. El encabezado no empieza con una fecha.
            if (count($fila) < 5 || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $fila[0])) {
                continue;
            }

            $inicio = CarbonImmutable::parse($fila[0])->startOfWeek();
            $s = $semanas[$inicio->toDateString()] ?? ['inicio' => $inicio, 'dias' => 0, 'clics' => 0, 'impresiones' => 0, 'suma' => 0.0];
            $impresiones = (int) $fila[2];
            $s['dias']++;
            $s['clics'] += (int) $fila[1];
            $s['impresiones'] += $impresiones;
            $s['suma'] += (float) str_replace(',', '.', $fila[4]) * $impresiones;
            $semanas[$inicio->toDateString()] = $s;
        }

        fclose($archivo);
        ksort($semanas);

        // Una semana incompleta parecería una caída que no existió.
        return array_values(array_map(fn (array $s) => [
            'inicio' => $s['inicio'],
            'clics' => $s['clics'],
            'impresiones' => $s['impresiones'],
            'posicion' => round($s['suma'] / $s['impresiones'], 1),
        ], array_filter($semanas, fn (array $s) => $s['dias'] === 7 && $s['impresiones'] > 0)));
    }
}
