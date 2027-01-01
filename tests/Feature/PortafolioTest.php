<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortafolioTest extends TestCase
{
    public function test_la_portada_muestra_todos_los_proyectos(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('De la búsqueda a la venta')
            ->assertSee(array_column(config('portafolio.proyectos'), 'titulo'));
    }

    public function test_cada_proyecto_abre_su_pagina_con_las_habilidades(): void
    {
        $portada = $this->get('/');

        foreach (config('portafolio.proyectos') as $proyecto) {
            $url = route('proyecto', $proyecto['slug']);
            $portada->assertSee('href="'.$url.'" target="_blank"', false);

            $this->get($url)
                ->assertOk()
                ->assertSee('Mis habilidades en este proyecto')
                ->assertSee([$proyecto['titulo'], ...array_keys($proyecto['habilidades']), ...array_values($proyecto['enlaces'] ?? [])]);

            foreach ($proyecto['capturas'] ?? [] as $captura) {
                $this->assertFileExists(public_path('img/proyectos/'.$captura['archivo']));
            }
        }
    }

    public function test_search_console_agrupa_semanas_completas(): void
    {
        $ruta = tempnam(sys_get_temp_dir(), 'sc');
        $filas = "Fecha,Clics,Impresiones,CTR,Posición\n";
        // Del lunes 5 al domingo 18 de enero, más un lunes suelto que no debe contar
        for ($d = 5; $d <= 19; $d++) {
            $filas .= sprintf("2026-01-%02d,%d,100,\"1,5%%\",%s\n", $d, $d < 12 ? 1 : 3, $d < 12 ? '20.0' : '10.5');
        }
        file_put_contents($ruta, $filas);

        $semanas = \App\Support\SearchConsole::semanas($ruta);
        unlink($ruta);

        $this->assertSame([7, 21], array_column($semanas, 'clics'));
        $this->assertSame([700, 700], array_column($semanas, 'impresiones'));
        $this->assertSame([20.0, 10.5], array_column($semanas, 'posicion'));
        $this->assertSame([], \App\Support\SearchConsole::semanas('no-existe.csv'));
    }

    public function test_equiterm_explica_su_arquitectura_y_sus_tablas(): void
    {
        $this->get(route('proyecto', 'equiterm'))
            ->assertSee(['Por qué esta arquitectura', 'Preparada para recibir pagos', 'Su propio sistema interno', '218', 'Ventas y clientes', 'Ejemplo: una cotización sin respuesta', 'Cómo funciona por dentro', 'Antes y después del SEO', '24 jul: empieza el SEO', 'partes de un boiler', 'Cómo Funciona un Boiler de Paso', 'bomba de calor bcp 110', 'pilas para boiler de paso', 'aquaplus']);

        foreach (collect(config('portafolio.proyectos'))->flatMap(fn ($p) => $p['habilidades'])->pluck('busquedas')->filter()->collapse() as $b) {
            $this->assertFileExists(public_path("img/seo/{$b['imagen']}-google.webp"));
            if (isset($b['cifras'])) {
                $this->assertFileExists(public_path("img/seo/{$b['imagen']}-grafica.webp"));
            }
        }
    }

    public function test_un_proyecto_que_no_existe_da_404(): void
    {
        $this->get('/proyectos/no-existe')->assertNotFound();
    }

    public function test_fuera_de_local_no_aparecen_datos_pendientes(): void
    {
        $this->get('/')
            ->assertDontSee('class="pendiente', false)
            ->assertDontSee('sin-foto', false)
            ->assertDontSee('PUESTO EN EQUITERM');
    }

    public function test_en_local_se_marcan_los_datos_pendientes(): void
    {
        $this->app['env'] = 'local';
        config(['portafolio.ciudad' => null]);

        $this->get('/')->assertSee('[CIUDAD]');
    }

    public function test_mac_del_norte_muestra_el_flujo_sin_datos_internos(): void
    {
        $this->get('/proyectos/mac-del-norte')->assertOk()
            ->assertSeeText('Ejemplo: seguimiento de cotizaciones')
            ->assertSeeText('Avisa al vendedor cuando responde')
            ->assertDontSee('webhook')
            ->assertDontSee('hstgr.cloud');
    }

    public function test_mac_del_norte_muestra_los_disenos_de_figma(): void
    {
        $proyecto = collect(config('portafolio.proyectos'))->firstWhere('slug', 'mac-del-norte');
        $respuesta = $this->get('/proyectos/mac-del-norte')->assertOk()
            ->assertSeeText('Flujos y sistema de diseño en Figma');

        $this->assertCount(4, $proyecto['interfaz']['capturas']);
        foreach ($proyecto['interfaz']['capturas'] as $captura) {
            $respuesta->assertSee('img/proyectos/'.$captura['archivo'], false);
            $this->assertSame([$captura['ancho'], $captura['alto']], array_slice(getimagesize(public_path('img/proyectos/'.$captura['archivo'])), 0, 2));
        }
    }

    public function test_hotel_fratelli_muestra_su_evolucion_sin_marca_de_fecha(): void
    {
        $this->get('/proyectos/hotel-fratelli')->assertOk()
            ->assertSeeText('Cada vez aparece más en Google')
            ->assertSeeText('4,920')
            ->assertDontSee('con-marca')
            ->assertSeeText('Lugar 4');
    }

    public function test_inicio_muestra_experiencia_y_botones_de_contacto(): void
    {
        $this->get('/')->assertOk()
            ->assertSeeText('Desarrollador Laravel')
            ->assertSeeText('Instituto Tecnológico de Zacatepec')
            ->assertSee('https://wa.me/527341036410?text=', false)
            ->assertSee('mailto:dilanp270105@gmail.com?subject=', false)
            ->assertDontSeeText('Hecho con Laravel');
    }

    public function test_la_finca_del_minero_muestra_su_evolucion(): void
    {
        $this->get('/proyectos/la-finca-del-minero')->assertOk()
            ->assertSeeText('2,070')
            ->assertSee('evolucion-finca.webp')
            ->assertSeeText('en su búsqueda de marca')
            ->assertDontSee('con-marca');
    }

    public function test_dental_saas_dice_que_es_un_proyecto_en_equipo(): void
    {
        $this->get('/proyectos/dental-saas')->assertOk()
            ->assertSeeText('equipo de cinco estudiantes')
            ->assertSeeText('Falta conectar al proveedor que timbra las facturas');
    }

    public function test_metodologia_e_interfaz_tipo_sap(): void
    {
        $this->get('/proyectos/dental-saas')->assertOk()->assertSeeInOrder(['Maquetación', 'Elección de la tecnología', 'Desarrollo por módulos']);
        $this->get('/proyectos/equiterm')->assertOk()->assertSeeText('Maquetación tipo SAP');
        foreach (config('portafolio.proyectos.0.interfaz.capturas') as $captura) {
            $this->assertFileExists(public_path('img/proyectos/'.$captura['archivo']));
        }
    }

    public function test_contacto_no_tiene_formulario_y_el_rol_es_fijo(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('<form', false)
            ->assertDontSee('data-roles', false)
            ->assertSee('<p class="rol">Full stack, SEO y SEM</p>', false);
    }

    public function test_migas_cv_y_qa(): void
    {
        $this->get('/proyectos/dental-saas')->assertOk()
            ->assertSee('aria-label="Migas de pan"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<span aria-current="page">Dental SaaS</span>', false);
        $this->get('/')->assertSee(config('portafolio.cv'))->assertSeeText('QA');
        $this->assertFileExists(public_path(config('portafolio.cv')));
    }

    public function test_equiterm_muestra_process_master_en_desarrollo(): void
    {
        $this->get('/proyectos/equiterm')->assertOk()
            ->assertSeeTextInOrder(['Automatización de procesos con n8n', 'Process Master', 'En desarrollo']);
    }

    public function test_los_anios_se_calculan_y_se_ven_las_cualidades(): void
    {
        $this->travelTo(now()->setDateTime(2026, 12, 31, 23, 59));
        $this->get('/')->assertSeeTextInOrder(['+4 años', 'en desarrollo web', '+3 años', 'en marketing digital', 'Mis cualidades', 'Liderazgo']);
        $this->travelTo(now()->setDateTime(2027, 1, 1, 0, 1));
        $this->get('/')->assertSeeTextInOrder(['+4 años', 'en desarrollo web', '+4 años', 'en marketing digital']);
        $this->travelTo(now()->setDateTime(2027, 12, 1, 0, 1));
        $this->get('/')->assertSeeTextInOrder(['+5 años', 'en desarrollo web', '+4 años', 'en marketing digital']);
    }

    public function test_la_portada_muestra_las_preguntas_frecuentes(): void
    {
        $this->get('/')->assertSeeTextInOrder(['Preguntas frecuentes', ...array_keys(config('portafolio.preguntas')), 'Platiquemos']);
    }
}
