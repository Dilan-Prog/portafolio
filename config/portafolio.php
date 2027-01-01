<?php

/*
 * Todo el contenido del portafolio vive aquí.
 * Un dato en null se ve entre corchetes en tu computadora y se oculta en producción.
 */
return [
    'nombre' => 'Dilan',
    'nombre_completo' => 'Dilan Yovani Garcia Gonzalez',
    'rol' => 'Full stack, SEO y SEM',
    'descripcion' => 'Ingeniero full stack y especialista en marketing digital, SEO y SEM. Sistemas, tiendas y apps con Laravel, React y React Native.',
    'presentacion' => 'Soy ingeniero full stack y especialista en marketing digital, SEO y SEM. Programo la tienda o el sistema, hago que lo encuentren en Google y mido las ventas que genera.',

    // Los años se calculan solos a partir de estas fechas
    'trayectoria' => [
        'en desarrollo web' => '2022-12-01',
        'en marketing digital' => '2023-01-01',
    ],

    // Rutas dentro de public/, por ejemplo 'img/dilan.jpg' y 'cv.pdf'
    'foto' => 'img/dilan.webp',
    'foto_chica' => 'img/dilan-rostro.webp',
    'cv' => 'cv/dilan-garcia-cv.pdf',

    'ciudad' => 'Cuernavaca, Morelos',
    'modalidad' => 'Híbrida o remota',
    'viajar' => 'Sí, disponible',
    'busco' => 'Full Stack Developer',
    'telefono' => '734 103 6410',
    'linkedin' => 'https://www.linkedin.com/in/dilan-yovani-garcia-gonzalez-066b672a8',
    'github' => 'https://github.com/Dilan-Prog',

    // Correo que se muestra y que recibe el formulario
    'correo' => env('CONTACTO_CORREO') ?: 'dilanp270105@gmail.com',

    'habilidades' => [
        'Desarrollo' => ['Laravel', 'PHP', 'MySQL', 'React', 'React Native', 'TypeScript'],
        'Marketing' => ['SEO', 'Semrush', 'Google Ads', 'Search Console', 'Conversiones'],
        'Diseño' => ['Figma', 'Claude Design'],
        'Calidad' => ['QA', 'PHPUnit'],
        'Procesos' => ['n8n', 'Process Master'],
        'IA' => ['Claude', 'Desarrollo con IA'],
    ],

    'recorrido' => [
        ['paso' => 'Búsqueda', 'titulo' => 'Alguien busca lo que vendes', 'marketing' => 'Palabras clave, anuncios y contenido para aparecer en esa búsqueda.', 'desarrollo' => 'Páginas rápidas y con datos estructurados que Google entiende.', 'campo' => 'Buscó', 'valor' => 'boiler industrial'],
        ['paso' => 'Visita', 'titulo' => 'Entra a tu sitio', 'marketing' => 'Una página que responde justo a lo que buscó.', 'desarrollo' => 'Tienda a la medida que guarda de qué anuncio llegó la visita.', 'campo' => 'Llegó por', 'valor' => 'Google Ads'],
        ['paso' => 'Venta', 'titulo' => 'Pide una cotización y compra', 'marketing' => 'Seguimiento por correo y WhatsApp hasta cerrar.', 'desarrollo' => 'CRM con cotizaciones, pagos y mensajes automáticos.', 'campo' => 'Compró', 'valor' => '$184,000'],
        ['paso' => 'Medición', 'titulo' => 'La venta regresa a la campaña', 'marketing' => 'La inversión se ajusta con ventas reales, además de clics.', 'desarrollo' => 'El sistema envía la conversión a Google Ads con su valor.', 'campo' => 'Conversión', 'valor' => 'Enviada'],
    ],

    'servicios' => [
        ['icono' => 'carpeta', 'titulo' => 'Sistemas internos', 'texto' => 'Ventas, almacén, producción, servicio y finanzas en un solo panel.'],
        ['icono' => 'telefono', 'titulo' => 'Apps móviles', 'texto' => 'React Native para trabajo en campo, también sin conexión.'],
        ['icono' => 'flujo', 'titulo' => 'Automatización', 'texto' => 'Flujos visuales, correo y WhatsApp con condiciones y esperas.'],
    ],

    'filtros' => ['todos' => 'Todos', 'sistemas' => 'Sistemas', 'tiendas' => 'Sitios y tiendas', 'movil' => 'Móvil', 'marketing' => 'SEO y SEM'],

    // Cada proyecto tiene su página en /proyectos/{slug}. Las capturas van en public/img/proyectos.
    // 'portada' es una captura real para la tarjeta; sin ella se usa la ilustración.
    // 'arte' es el nombre de la ilustración en resources/views/partials/arte
    'proyectos' => [
        [
            'arte' => 'equiterm',
            'portada' => 'equiterm.webp',
            'destacado' => true,
            'tipos' => ['sistemas', 'marketing'],
            'titulo' => 'Equiterm Industries',
            'texto' => 'Sistema de ventas, almacén, producción, servicio y finanzas. Une cada venta con el anuncio que la trajo. Escribí 608 de sus 713 commits.',
            'tecnologias' => 'Laravel, React, n8n, Google Ads',
            'slug' => 'equiterm',
            'resumen' => 'Tienda en línea y sistema interno de una empresa de calderas y calentadores industriales. Ventas, almacén, producción, servicio y finanzas trabajan en el mismo lugar. Escribí 608 de sus 713 commits.',
            'enlaces' => [
                'Ver la tienda' => 'https://equitermindustries.com.mx',
            ],
            'capturas' => [
                ['archivo' => 'equiterm.webp', 'alt' => 'Portada de la tienda pública de Equiterm Industries.'],
            ],
            'mapa' => ['titulo' => 'Del anuncio a la venta', 'pasos' => ['Anuncio en Google' => 'buscar', 'Visita a la tienda' => 'ventana', 'Prospecto' => 'persona', 'Cotización' => 'hoja', 'Venta' => 'dinero'], 'cierre' => 'El valor de la venta regresa a Google Ads'],
            'interfaz' => [
                'titulo' => 'Maquetación tipo SAP',
                'texto' => 'Maqueté el sistema interno con la lógica de pantallas de SAP: mucha información a la vista, sin saltar de una página a otra.',
                'capturas' => [
                    ['archivo' => 'equiterm-cotizacion.webp', 'ancho' => 1872, 'alto' => 958, 'alt' => 'Nueva cotización: datos generales arriba, productos en una tabla y el detalle de cada producto abajo.'],
                    ['archivo' => 'equiterm-productos.webp', 'ancho' => 1758, 'alto' => 881, 'alt' => 'Lista de productos con filtros por columna. Se abre encima de la cotización sin perder lo capturado.'],
                ],
                'puntos' => [
                    'Todo en una pantalla' => ['ventana', 'La cotización reúne los datos generales, los productos y su detalle. El vendedor no cambia de página para terminarla.'],
                    'Tabla como hoja de cálculo' => ['tabla', 'Se puede editar en la celda, filtrar por columna y pegar desde Excel.'],
                    'Atajos de teclado' => ['lapiz', 'F4 busca un producto, F2 edita y Esc cancela. Quien captura todo el día avanza más rápido.'],
                ],
                'nota' => 'Los nombres y códigos de producto, precios, costos, existencias y condiciones de pago están ocultos.',
            ],
            'decisiones' => [
                'Automatización de procesos con n8n' => [
                    'Process Master' => ['flujo', 'En desarrollo. Automatización de procesos de Equiterm con n8n.'],
                    'Correos que se vuelven tareas' => ['sobre', 'Cada solicitud que llega por correo crea un lead y una tarea, y avisa al responsable.'],
                    'Limpieza de cotizaciones' => ['reloj', 'Un flujo programado cada mes marca como vencidas las cotizaciones en borrador antiguas y manda un resumen.'],
                ],
            ],
            'habilidades' => [
                'Laravel y MySQL' => [
                    'texto' => 'Programé los módulos de ventas, cotizaciones, almacén, producción, servicio y finanzas.',
                    'escena' => 'modulos',
                    'datos' => ['Ventas' => 'grafica', 'Cotizaciones' => 'hoja', 'Almacén' => 'caja', 'Producción' => 'fabrica', 'Servicio' => 'llave', 'Finanzas' => 'dinero'],
                    'detalle' => 'arquitectura',
                    'arquitectura' => [
                        'capas' => [
                            'Quién lo usa' => ['Clientes en la tienda', 'Equipo en el panel', 'Técnicos en la app'],
                            'Laravel' => ['Rutas y permisos', 'Servicios con las reglas del negocio', 'Tareas en segundo plano'],
                            'MySQL' => ['Una sola base de datos'],
                        ],
                        'porque' => 'Elegí Laravel pensando en la expansión de Equiterm. La página tenía que poder crecer hasta recibir pagos y tener su propio sistema de administración, sin empezar de cero.',
                        // Fechas tomadas de las migraciones del proyecto
                        'crecimiento' => ['Abril' => 'Catálogo de productos', 'Mayo' => 'Cotizaciones', 'Julio' => 'Órdenes de venta', 'Septiembre' => 'Pagos con Mercado Pago'],
                        'razones' => [
                            'Preparada para recibir pagos' => ['tarjeta', 'Laravel permite conectar Mercado Pago y confirmar cada cobro desde el servidor. El pago queda unido a su pedido.'],
                            'Su propio sistema interno' => ['escudo', 'El panel de administración vive en el mismo proyecto, con usuarios y permisos por rol. Equiterm lo adapta a su forma de trabajar.'],
                            'Un solo sistema' => ['ventana', 'La tienda, el panel y la app comparten las mismas reglas y los mismos clientes, sin copiar datos entre programas.'],
                            'MySQL por las relaciones' => ['flujo', 'Una venta toca al cliente, al inventario y al pago. MySQL cuida que esos datos coincidan y, si un paso falla, se cancela todo el cambio.'],
                            'Lo lento va aparte' => ['reloj', 'Correos, WhatsApp, avisos de Mercado Pago y conversiones de Google tienen sus propias tareas en segundo plano.'],
                            'React solo donde hace falta' => ['lapiz', 'Los editores de automatizaciones y correos necesitan arrastrar piezas. El resto usa Blade, que es más simple de mantener.'],
                        ],
                        'porque_tablas' => 'Cada cosa tiene su propia tabla y se conecta con las demás. Un cliente se registra una vez, y sus cotizaciones y pedidos apuntan a él. El pedido sí guarda una copia del nombre y el precio del producto, para que una venta ya hecha no cambie si después cambia el catálogo.',
                        'tablas' => [
                            'Ventas y clientes' => [40, 'Prospectos, negocios, cotizaciones y pedidos guardan cada uno su propio historial.'],
                            'Tienda y catálogo' => [32, 'Un producto puede tener muchas fotos, atributos, documentos y categorías.'],
                            'Correo, WhatsApp y automatización' => [32, 'Cada flujo guarda sus pasos, quién está inscrito y qué se le envió.'],
                            'Almacén, compras y envíos' => [29, 'Cada entrada, salida y traspaso queda registrado para saber dónde está la mercancía.'],
                            'Servicio técnico' => [25, 'Un reporte lleva mediciones, materiales, fotos y la calificación del cliente.'],
                            'Usuarios y sistema' => [18, 'Permisos por rol, configuración, bitácora y tareas internas de Laravel.'],
                            'Contenido y SEO' => [15, 'Blog, menús, páginas y redirecciones se editan sin tocar el código.'],
                            'Anuncios y medición' => [12, 'Cada visita se guarda con su anuncio para unirla después con la venta.'],
                            'Producción y proyectos' => [8, 'Un equipo se arma con varios componentes y cada orden guarda su avance.'],
                            'Finanzas y pagos' => [7, 'Un pago se puede aplicar a las cuentas que le corresponden.'],
                        ],
                        'nota' => 'Conteo de las migraciones del proyecto en diciembre de 2026. Las áreas son una agrupación para explicarlo.',
                    ],
                ],
                'Automatización' => [
                    'texto' => 'Programé un sistema de automatización propio dentro de Equiterm. El equipo arma sus flujos en una pantalla visual, sin tocar código.',
                    'detalle' => 'flujo',
                    'flujo' => [
                        'titulo' => 'Ejemplo: una cotización sin respuesta',
                        'texto' => 'El cliente recibe su correo y el sistema espera. Si la cotización sigue pendiente, insiste por WhatsApp. Al final le deja una tarea al vendedor para que llame.',
                        'pasos' => [
                            ['disparador', 'hoja', 'Se crea una cotización'],
                            ['mensaje', 'sobre', 'Envía un correo al cliente'],
                            ['datos', 'reloj', 'Espera 2 días'],
                            ['decision', 'rombo', '¿Sigue pendiente?', 'No: termina'],
                            ['mensaje', 'chat', 'Envía un WhatsApp'],
                            ['datos', 'reloj', 'Espera 3 días'],
                            ['decision', 'rombo', '¿Ya aceptó?', 'Sí: termina'],
                            ['crm', 'campana', 'Crea una tarea para el vendedor'],
                        ],
                        // Contado en el código: config/automatable_modules.php y WorkflowActionExecutor (sin notify_rep, que aún no envía nada)
                        'cifras' => ['Tipos de datos que inician un flujo' => '47', 'Acciones disponibles' => '9', 'Revisa las esperas' => 'Cada minuto'],
                        'partes_titulo' => 'Cómo funciona por dentro',
                        'partes' => [
                            'Inicio' => ['campana', 'Un flujo empieza cuando algo se crea, cambia o lleva tiempo sin moverse, como un negocio o un chat.'],
                            'Caminos' => ['flujo', 'Puede dividirse según los datos, seguir varios caminos a la vez y volver a unirse.'],
                            'Acciones' => ['sobre', 'Envía correos y WhatsApp, crea tareas, mueve negocios de etapa y se conecta con otros sistemas.'],
                            'Reglas de WhatsApp' => ['chat', 'En las 24 horas que permite WhatsApp envía texto libre. Después solo usa plantillas aprobadas.'],
                            'Modo de prueba' => ['escudo', 'Recorre el flujo con datos de ejemplo sin enviar nada a nadie.'],
                            'Historial' => ['reloj', 'Guarda el resultado de cada paso y permite deshacer cambios en el flujo.'],
                        ],
                        'nota' => 'Los días y pasos del ejemplo son ilustrativos.',
                    ],
                ],
                'React' => [
                    'texto' => 'Hice los editores visuales de automatizaciones y de correos.',
                    'escena' => 'lienzo',
                    'datos' => ['Llega un prospecto', '¿Ya respondió?', 'Crear una tarea', 'Enviar WhatsApp'],
                ],
                'Google Ads y SEM' => [
                    'texto' => 'Programé el registro del anuncio que trajo cada visita, prospecto y cotización, y el envío de las ventas a Google Ads.',
                    'escena' => 'barras',
                    'datos' => ['boiler industrial' => ['$415,000', 92], 'caldera de vapor' => ['$184,000', 48], 'calentador solar' => ['$128,000', 34]],
                ],
                'Mercado Pago' => [
                    'texto' => 'Integré Mercado Pago y la conciliación del estado de cada pedido.',
                    'escena' => 'recibo',
                    'datos' => ['titulo' => 'Pedido 2041', 'filas' => ['Calentador' => '$18,900', 'Mercado Pago' => 'Tarjeta'], 'sello' => 'Pago aprobado'],
                ],
                'SEO técnico' => [
                    'texto' => 'Investigué las palabras clave y revisé el SEO técnico con Semrush. Después agregué mapa del sitio y datos estructurados en productos y catálogo para que Google los entienda.',
                    'escena' => 'resultado',
                    'datos' => ['busqueda' => 'calderas industriales', 'sitio' => 'equitermindustries.com.mx', 'titulo' => 'Calderas industriales | Equiterm', 'texto' => 'Precio, disponibilidad y marca listos para que Google los lea.'],
                    'detalle' => 'busquedas',
                    'evolucion' => [
                        'titulo' => 'Antes y después del SEO',
                        'texto' => 'La mayor parte del desarrollo quedó lista el 24 de julio de 2026, y desde ese día empezaron las estrategias SEO. Antes, el sitio recibía 3 clics al día como máximo. Después llegó a 25.',
                        'imagen' => 'evolucion.webp', 'alto' => 312,
                        'alt' => 'Gráfica de clics e impresiones de todo el sitio, casi plana antes del 24 de julio y en aumento después',
                        // Lugar de la fecha a lo ancho de la gráfica, en porcentaje
                        'marca' => 35.66,
                        'marca_texto' => '24 jul: empieza el SEO',
                        'cifras' => ['Clics' => '1,040', 'Impresiones' => '58,100', 'Porcentaje de clics' => '1.8 %', 'Posición media' => '12.8'],
                        'nota' => 'Azul: clics. Morado: impresiones. Search Console, todo el sitio, del 4 de mayo al 20 de diciembre de 2026.',
                    ],
                    'busquedas' => [
                        [
                            'termino' => 'partes de un boiler',
                            'destacado' => ['Lugar 1', 'en los resultados web'],
                            'texto' => 'Una guía que Google muestra como primer resultado web, justo después de su resumen con IA. Empezó a aparecer a finales de noviembre.',
                            'imagen' => 'partes',
                            'resultados' => [
                                [
                                    'propio' => true,
                                    'sitio' => 'equitermindustries.com.mx',
                                    'ruta' => 'equitermindustries.com.mx › coleccion › como-f...',
                                    'titulo' => 'Cómo Funciona un Boiler de Paso y Cuáles Son Sus Partes',
                                    'texto' => 'Un boiler de paso calienta el agua en el momento en que abres la llave, sin almacenarla en un tanque. Cuando detecta que el agua fluye, enciende un quemador de ...',
                                ],
                                [
                                    'sitio' => 'Facebook · Refrigeraciónes Sahuaro',
                                    'ruta' => 'Más de 10 reacciones · hace 1 año',
                                    'titulo' => 'Componentes de boiler o calentador de paso #fblifestyle ...',
                                    'texto' => 'Los elementos más importantes en una caldera son: el conjunto del quemador, la cámara de combustión, el intercambiador de calor, la chimenea y ...',
                                ],
                            ],
                            'cifras' => ['Impresiones' => '7,810', 'Posición media' => '7.6', 'Clics' => '23'],
                            'colores' => 'Morado: impresiones. Naranja: posición. Azul: clics.',
                            'periodo' => 'del 21 de septiembre al 20 de diciembre de 2026',
                        ],
                        [
                            'termino' => 'bomba de calor bcp 110',
                            'destacado' => ['Lugar 2', 'en los resultados'],
                            'texto' => 'Google ya muestra el precio y la disponibilidad del producto junto al resultado.',
                            'imagen' => 'bomba', 'alto_grafica' => 320,
                            'resultados' => [
                                [
                                    'sitio' => 'Rinnai México',
                                    'ruta' => 'indmass.com.mx › tienda › inicio › 1131-bomba...',
                                    'titulo' => 'Bomba de calor BCP PRO 110',
                                    'texto' => 'Producto de Alta eficiencia energética. Producto energético amigable con el medio ambiente. Intercambiador de titanio. EEV Válvula de expansión con ...',
                                ],
                                [
                                    'propio' => true,
                                    'sitio' => 'equitermindustries.com.mx',
                                    'ruta' => 'equitermindustries.com.mx › ... › Bombas de calor',
                                    'titulo' => 'Bomba de Calor BCP 110 Masstercal - Equiterm Industries',
                                    'texto' => 'Bomba de calor BCP Pro 110 de 110000 BTU con tecnología Inverter. Calienta y enfría tu alberca o piscina con alta eficiencia y 5 años de garantía.',
                                    'precio' => 'MXN 177,580.00',
                                ],
                            ],
                            'cifras' => ['Impresiones' => '48', 'Posición media' => '8.6', 'Clics' => '1'],
                            'colores' => 'Morado: impresiones.',
                            'periodo' => 'de mayo a diciembre de 2026',
                        ],
                        [
                            'termino' => 'pilas para boiler de paso',
                            'destacado' => ['8.3', 'de posición media'],
                            'texto' => 'Una guía que responde la duda del cliente y acerca la tienda a quien todavía no busca un producto.',
                            'imagen' => 'pilas',
                            'resultados' => [
                                [
                                    'propio' => true,
                                    'sitio' => 'equitermindustries.com.mx',
                                    'ruta' => 'equitermindustries.com.mx › coleccion › pilas-p...',
                                    'titulo' => 'Pilas para boiler de paso: qué tipo usar y cuándo cambiarlas',
                                    'texto' => 'Los modelos que funcionan con pilas suelen usar pilas alcalinas grandes, comúnmente tipo D de 1.5 V, aunque el tipo y la cantidad cambian según el modelo. La ...',
                                ],
                            ],
                            'cifras' => ['Impresiones' => '8,880', 'Posición media' => '8.3', 'Clics' => '9'],
                            'colores' => 'Morado: impresiones. Naranja: posición. Azul: clics.',
                            'periodo' => 'del 23 de noviembre al 20 de diciembre de 2026',
                        ],
                        [
                            'termino' => 'aquaplus',
                            'destacado' => ['11.3', 'de posición media'],
                            'texto' => 'La colección de la marca pasó de casi no aparecer en septiembre a tener impresiones casi todos los días.',
                            'imagen' => 'aquaplus',
                            'resultados' => [
                                [
                                    'sitio' => 'Rinnai México',
                                    'ruta' => 'rinnai.mx › producto › purificador-aquaplus-mo...',
                                    'titulo' => 'PURIFICADOR AQUAPLUS MODULAR 4 SS-UV-M ...',
                                    'texto' => 'Sistemas de purificación compuestos por módulos intercambiables que permiten adaptarse a distintas calidades de agua y capacidades. Integran varias etapas de ...',
                                ],
                                [
                                    'propio' => true,
                                    'sitio' => 'equitermindustries.com.mx',
                                    'ruta' => 'equitermindustries.com.mx › coleccion › aquaplus',
                                    'titulo' => 'aquaplus - Equiterm Industries',
                                    'texto' => 'Comercializadora y distribuidora de equipos industriales: calderas, calentadores y tratamiento de agua. Servicios Calderas Industriales · Mantenimiento ...',
                                ],
                            ],
                            'cifras' => ['Impresiones' => '178', 'Posición media' => '11.3', 'Clics' => '3'],
                            'colores' => 'Morado: impresiones. Naranja: posición.',
                            'periodo' => 'del 21 de septiembre al 20 de diciembre de 2026',
                        ],
                    ],
                    // Opcional, para la evolución de todo el sitio: exporta Rendimiento desde Search Console y guarda aquí su archivo Gráfico.csv
                    'search_console' => 'search-console-equiterm.csv',
                ],
            ],
            'nota' => 'El sistema interno es privado, por eso solo se muestra la tienda pública.',
        ],
        [
            'arte' => 'app',
            'tipos' => ['movil'],
            'titulo' => 'App móvil de Equiterm',
            'texto' => 'Reportes, fotos y firmas del técnico. Si no hay señal, todo espera en una bandeja y se envía después sin duplicarse.',
            'tecnologias' => 'React Native, Expo, TypeScript',
            'slug' => 'app-movil-equiterm',
            'resumen' => 'App para que los técnicos de Equiterm levanten sus reportes de servicio en campo, con fotos y firmas, aunque no haya señal.',
            'mapa' => ['titulo' => 'Un reporte sin señal', 'pasos' => ['Fotos y firma' => 'camara', 'Se guarda en el teléfono' => 'telefono', 'Vuelve la señal' => 'senal', 'Llega al sistema' => 'ventana'], 'cierre' => 'Cada reporte se envía una sola vez'],
            'maqueta' => [
                'titulo' => 'Maquetación de la app',
                'texto' => 'Antes de programar se diseñaron las pantallas para teléfono y tableta, en modo claro y oscuro, junto con los estados de carga, error y sin conexión.',
                'pantallas' => [
                    'Inicio' => ['inicio', 'Accesos según el rol y los servicios del día.'],
                    'Nuevo reporte' => ['nuevo-reporte', 'Captura en cinco pasos, del cliente a la firma.'],
                    'Agenda sin conexión' => ['agenda', 'Avisa que no hay señal y muestra los datos guardados.'],
                    'Bandeja de salida' => ['bandeja', 'Lo pendiente, lo enviado y lo que hay que reintentar.'],
                ],
                'nota' => 'Pantallas del diseño, con datos ficticios.',
            ],
            'decisiones' => [
                'Por qué esta tecnología' => [
                    'React Native y Expo' => ['telefono', 'Un solo código sirve para Android, iPhone y tableta. Expo ya incluye la cámara, la ubicación y el guardado seguro que necesita el técnico.'],
                    'TypeScript' => ['escudo', 'Los reportes tienen muchos datos. Los tipos avisan de un campo faltante o mal escrito al programar, antes de que falle en campo.'],
                    'Laravel en el servidor' => ['ventana', 'El sistema de Equiterm ya estaba en Laravel. La app aprovecha sus usuarios, permisos y reglas en lugar de duplicarlos.'],
                ],
                'Cómo funciona' => [
                    'Por medio de una API' => ['flujo', 'La app no toca la base de datos. Pide y envía la información a una API de Laravel, y cada persona entra con un token guardado de forma segura en su teléfono.'],
                    'También sin internet' => ['caja', 'Los datos consultados quedan guardados en el teléfono, así que se pueden ver sin señal. Lo que se captura espera en la bandeja de salida.'],
                    'Al volver la señal' => ['senal', 'La bandeja se envía sola. Cada envío lleva una clave única para que el servidor reconozca los repetidos y no duplique el reporte.'],
                ],
            ],
            'habilidades' => [
                'React Native y Expo' => [
                    'texto' => 'Hice una sola app para teléfono y tableta, con lista y detalle lado a lado en pantallas grandes.',
                    'escena' => 'pantallas',
                    'datos' => [],
                ],
                'TypeScript' => [
                    'texto' => 'Toda la app está escrita con tipos, desde las pantallas hasta la conexión con el servidor.',
                    'escena' => 'codigo',
                    'datos' => 'type Reporte = {
  folio: string
  fotos: Foto[]
  firma: Firma | null
  estado: \'en cola\' | \'enviado\'
}',
                ],
                'Trabajo sin conexión' => [
                    'texto' => 'Lo que el técnico captura se guarda en el dispositivo y espera en una bandeja. Al volver la señal se envía sin duplicarse.',
                    'escena' => 'estados',
                    'datos' => ['Reporte de servicio' => ['hoja', 'Enviado'], 'Fotos del equipo' => ['camara', 'En cola'], 'Firma del cliente' => ['lapiz', 'En cola']],
                ],
                'API con Laravel' => [
                    'texto' => 'La app se conecta al sistema de Equiterm, con inicio de sesión y menú según los permisos de cada persona.',
                    'escena' => 'estados',
                    'datos' => ['Reportes de servicio' => ['hoja', 'Permitido'], 'Agenda de servicios' => ['reloj', 'Permitido'], 'Otros módulos' => ['escudo', 'Según el rol']],
                ],
            ],
            'nota' => 'Es una app interna de la empresa, por eso no tiene enlace público.',
        ],
        [
            'arte' => 'mac',
            'portada' => 'mac.webp',
            'tipos' => ['tiendas'],
            'titulo' => 'Mac del Norte',
            'texto' => 'Tienda en línea de controles y equipo industrial. La desarrollé de 2024 a enero de 2027.',
            'tecnologias' => 'Laravel, Stripe, PayPal, n8n, Figma',
            'slug' => 'mac-del-norte',
            'resumen' => 'Tienda en línea de instrumentación, control y combustión industrial en Monterrey, con envíos a todo México. Trabajé en ella de 2024 a enero de 2027.',
            'enlaces' => [
                'Ver la tienda' => 'https://www.macdelnorte.com',
            ],
            'capturas' => [
                ['archivo' => 'mac.webp', 'ancho' => 1260, 'alto' => 784, 'alt' => 'Portada de la tienda de Mac del Norte.'],
            ],
            'mapa' => ['titulo' => 'De la búsqueda al pedido', 'pasos' => ['Búsqueda en Google' => 'buscar', 'Página de la marca' => 'ventana', 'Carrito o cotización' => 'carrito', 'Pago en línea' => 'tarjeta']],
            'interfaz' => [
                'titulo' => 'Flujos y sistema de diseño en Figma',
                'texto' => 'Documenté en Figma cómo se mueve un cliente por la tienda y con qué piezas se arma cada pantalla. Los componentes siguen el diseño atómico: de lo más pequeño a la sección completa.',
                // No publicar la sección "HUECOS" del tablero de flujos: son pendientes internos de la tienda.
                'capturas' => [
                    ['archivo' => 'mac-figma-flow.webp', 'ancho' => 2332, 'alto' => 532, 'alt' => 'Flujo de carrito y checkout: qué pasa si el cliente no ha iniciado sesión, prefiere cotizar o no tiene una dirección guardada.'],
                    ['archivo' => 'mac-figma-atomos.webp', 'ancho' => 2200, 'alto' => 824, 'alt' => 'Átomos: botones, campos de formulario y etiquetas con sus estados.'],
                    ['archivo' => 'mac-figma-moleculas.webp', 'ancho' => 2200, 'alto' => 927, 'alt' => 'Moléculas: tarjeta de producto en tres casos, resumen del pedido y pasos de compra.'],
                    ['archivo' => 'mac-figma-organismos.webp', 'ancho' => 2400, 'alto' => 530, 'alt' => 'Organismos: encabezado para escritorio, tableta y celular, con y sin sesión iniciada.'],
                ],
                'puntos' => [
                    'Siete flujos' => ['flujo', 'Cuenta, catálogo, carrito, pago, cotización, pedidos y servicios. Cada decisión del cliente tiene su camino.'],
                    'Átomos, moléculas y organismos' => ['carpeta', 'Un botón forma parte de una tarjeta, y la tarjeta de una sección. Las piezas se reutilizan en todas las pantallas.'],
                    'Colores y medidas con nombre' => ['lapiz', 'Colores, tipografía, espacios y sombras se definen una sola vez y se aplican según su función.'],
                ],
                'nota' => 'Toca una imagen para verla completa.',
            ],
            'tendencia' => [
                // Datos de Mac del Norte: en false la sección solo se ve en tu computadora.
                'publicar' => true,
                'titulo' => 'Presencia en Google',
                'texto' => 'Di seguimiento en Search Console a las visitas que llegan desde Google y a las veces que aparece la tienda.',
                'imagen' => 'mac-tendencia.webp',
                'alt' => 'Gráfica diaria de clics e impresiones de la tienda en Google, sin cifras.',
                'periodo' => ['Agosto de 2025', 'Diciembre de 2026'],
                'nota' => 'Se omiten las cifras y las búsquedas por confidencialidad. Clics e impresiones usan escalas distintas.',
            ],
            'habilidades' => [
                'Laravel y MySQL' => [
                    'texto' => 'Programé el catálogo por marcas y categorías, las variantes de producto, el carrito y el panel de administración.',
                    'escena' => 'modulos',
                    'datos' => ['Marcas' => 'escudo', 'Categorías' => 'carpeta', 'Variantes' => 'flujo', 'Carrito' => 'carrito', 'Cupones' => 'dinero', 'Panel' => 'ventana'],
                ],
                'Pagos en línea' => [
                    'texto' => 'Integré Stripe y PayPal, incluida la información de meses sin intereses.',
                    'escena' => 'recibo',
                    'datos' => ['titulo' => 'Tu pedido', 'filas' => ['Control de temperatura' => '$4,850', 'Válvula de gas' => '$6,300'], 'logos' => ['Stripe' => ['stripe.svg', 640, 268], 'PayPal' => ['paypal.png', 792, 210]]],
                ],
                'Integración con Aspel' => [
                    'texto' => 'Conecté la tienda con los productos, precios y ventas del sistema administrativo.',
                    'escena' => 'estados',
                    'datos' => ['Productos' => ['caja', 'Al día'], 'Precios' => ['dinero', 'Al día'], 'Ventas' => ['grafica', 'Al día']],
                ],
                'Marketing por correo' => [
                    'texto' => 'Creé campañas, listas de contactos y secuencias de correos desde el mismo panel.',
                    'escena' => 'estados',
                    'datos' => ['Lista de contactos' => ['persona', 'Paso 1'], 'Primer correo' => ['sobre', 'Paso 2'], 'Espera' => ['reloj', 'Paso 3'], 'Siguiente correo' => ['sobre', 'Paso 4']],
                ],
                'SEO y Google Shopping' => [
                    'texto' => 'Con la investigación de Semrush hice páginas por marca con datos estructurados y el catálogo para Google Merchant Center. En esta búsqueda, la tienda aparece en la primera página de Google (22 de diciembre de 2026).',
                    'escena' => 'resultado',
                    'datos' => ['busqueda' => 'control de temperatura dc1040', 'sitio' => 'www.macdelnorte.com', 'titulo' => 'Control de temperatura DC1040CT-101-000-E', 'texto' => 'SKU / Clave AL1-1123; Modelo DC1040CT-101-000-E; Marca Honeywell'],
                    'amplia' => true,
                ],
                'Automatización con n8n' => [
                    'texto' => 'Conecté el CRM y WhatsApp para dar seguimiento a cada cotización sin que el vendedor tenga que acordarse.',
                    'detalle' => 'flujo',
                    'flujo' => [
                        'titulo' => 'Ejemplo: seguimiento de cotizaciones',
                        'texto' => 'Si un cliente recibe su cotización y no contesta, el flujo le escribe en los días acordados. Se detiene cuando compra o responde.',
                        // Cada paso: tipo (color), icono, texto y, si aplica, la otra salida
                        'pasos' => [
                            ['disparador', 'reloj', 'Revisa las cotizaciones cada hora'],
                            ['decision', 'rombo', '¿Ya compró o respondió?', 'Sí: se detiene'],
                            ['mensaje', 'chat', 'Envía un WhatsApp de seguimiento'],
                            ['crm', 'campana', 'Avisa al vendedor cuando responde'],
                        ],
                        'nota' => 'Resumen de un flujo real de 72 pasos, uno de los 6 que están en producción.',
                    ],
                ],
            ],
        ],
        [
            'arte' => 'dental',
            'portada' => 'dental-agenda.webp',
            'tipos' => ['sistemas'],
            'titulo' => 'Dental SaaS',
            'texto' => 'Sistema web para clínicas dentales, con agenda, expediente y finanzas. Proyecto escolar en equipo.',
            'tecnologias' => 'Laravel, MySQL, JavaScript, Figma',
            'slug' => 'dental-saas',
            'resumen' => 'Reúne en un solo lugar la agenda, los expedientes, los presupuestos y el inventario de una clínica dental. Es un proyecto escolar de un equipo de cinco estudiantes, presentado en la EXPROM 2026.',
            'capturas' => [
                ['archivo' => 'dental-agenda.webp', 'alt' => 'Agenda semanal, con un color para cada doctor.'],
                ['archivo' => 'dental-odontograma.webp', 'alt' => 'Odontograma del paciente, con el estado de cada pieza y su historial.'],
                ['archivo' => 'dental-inventario.webp', 'alt' => 'Inventario con avisos de insumos por agotarse o caducar.'],
            ],
            'mapa' => ['titulo' => 'De la cita al cobro', 'pasos' => ['Cita' => 'reloj', 'Expediente' => 'hoja', 'Presupuesto' => 'lapiz', 'Factura' => 'tabla', 'Pago' => 'dinero'], 'cierre' => 'Todo queda ligado al mismo paciente'],
            'metodologia' => [
                'titulo' => 'Cómo lo trabajamos',
                'texto' => 'Primero hicimos la maquetación. Después desarrollamos el sistema con la tecnología adecuada para lo que ya estaba diseñado.',
                'pasos' => [
                    'Maquetación' => 'Diseñamos las pantallas en Figma para acordar qué vería cada persona de la clínica antes de programar.',
                    'Elección de la tecnología' => 'Elegimos Laravel por sus usuarios, permisos y pruebas, y MySQL porque pacientes, citas y pagos están relacionados.',
                    'Desarrollo por módulos' => 'Construimos primero el acceso y la base de datos, y luego la agenda, el expediente, las finanzas y el inventario.',
                    'Pruebas y ajuste visual' => 'Probamos cada módulo y comparamos las pantallas terminadas con el diseño de Figma.',
                ],
            ],
            'decisiones' => [
                'Cómo está pensado' => [
                    'Una base, muchas clínicas' => ['escudo', 'Varias clínicas pueden usar el mismo sistema. Cada consulta se filtra por clínica para que ninguna vea los datos de otra.'],
                    'Nada clínico se borra' => ['hoja', 'Si cambia el estado de un diente, el dato anterior se conserva con su fecha y su doctor.'],
                    'Listo para facturar' => ['tabla', 'El sistema valida los datos fiscales y calcula los impuestos. Falta conectar al proveedor que timbra las facturas.'],
                ],
            ],
            'habilidades' => [
                'Laravel y MySQL' => [
                    'texto' => 'Los módulos clínicos y administrativos comparten una base de datos de más de 60 tablas.',
                    'escena' => 'modulos',
                    'datos' => ['Agenda' => 'reloj', 'Pacientes' => 'persona', 'Recetas' => 'hoja', 'Finanzas' => 'dinero', 'Inventario' => 'caja', 'Usuarios' => 'escudo'],
                ],
                'Permisos por rol' => [
                    'texto' => 'Cada persona ve solo lo que le toca, y los cambios de permisos quedan registrados.',
                    'escena' => 'estados',
                    'datos' => ['Ver expediente' => ['hoja', 'Permitido'], 'Agendar cita' => ['reloj', 'Permitido'], 'Cambiar roles' => ['escudo', 'Bloqueado']],
                ],
                'Pruebas automáticas' => [
                    'texto' => 'PHPUnit revisa cada módulo. En noviembre de 2026 pasaron 1,046 pruebas, ninguna falló y 4 se omitieron.',
                    'escena' => 'barras',
                    // Pruebas por area, tomadas del cartel de la EXPROM 2026
                    'datos' => ['Facturación y finanzas' => ['122', 100], 'Presupuestos' => ['100', 82], 'Expediente' => ['75', 61], 'Agenda' => ['54', 44]],
                ],
                'Diseño en Figma' => [
                    'texto' => 'Las pantallas se diseñaron primero en Figma y después se ajustó el sistema a ese diseño, también para celular.',
                    'escena' => 'fotos',
                    'datos' => ['dental-agenda.webp', 'dental-odontograma.webp'],
                ],
            ],
            'nota' => 'Las capturas usan pacientes ficticios. El sistema sigue en desarrollo y todavía no tiene enlace público.',
        ],
        [
            'arte' => 'hotel',
            'portada' => 'fratelli.webp',
            'tipos' => ['tiendas', 'marketing'],
            'titulo' => 'Hotel Fratelli',
            'texto' => 'Sitio de un hotel en Aguascalientes, con páginas para las búsquedas que hacen sus huéspedes.',
            'tecnologias' => 'Laravel, SEO local',
            'slug' => 'hotel-fratelli',
            'resumen' => 'Sitio de Hotel Fratelli, en Aguascalientes. Está hecho para aparecer en Google cuando alguien busca dónde hospedarse y llevarlo directo a WhatsApp.',
            'enlaces' => [
                'Ver Hotel Fratelli' => 'https://hotelfratelli.com.mx/hoteles-en-aguascalientes',
            ],
            'capturas' => [
                ['archivo' => 'fratelli.webp', 'alt' => 'Portada de Hotel Fratelli.'],
            ],
            'mapa' => ['titulo' => 'De la búsqueda a la reservación', 'pasos' => ['Búsqueda en Google' => 'buscar', 'Página para esa búsqueda' => 'ventana', 'Habitación' => 'cama', 'WhatsApp del hotel' => 'chat']],
            'habilidades' => [
                'SEO local' => [
                    'texto' => 'Investigué en Semrush qué buscan los huéspedes e hice páginas para tres búsquedas concretas: hoteles cerca de la Feria de San Marcos, hoteles económicos y hoteles en el centro.',
                    'detalle' => 'busquedas',
                    'evolucion' => [
                        'titulo' => 'Cada vez aparece más en Google',
                        'texto' => 'En septiembre el sitio aparecía unas 20 veces al día en Google. Desde finales de octubre aparece más de 40.',
                        'imagen' => 'evolucion-fratelli.webp', 'alto' => 312,
                        'alt' => 'Gráfica de clics e impresiones de Hotel Fratelli, con más impresiones desde finales de octubre',
                        'cifras' => ['Clics' => '82', 'Impresiones' => '4,920', 'Porcentaje de clics' => '1.7 %', 'Posición media' => '10.5'],
                        'nota' => 'Azul: clics. Morado: impresiones. Search Console, todo el sitio, del 12 de julio al 20 de diciembre de 2026.',
                    ],
                    'busquedas' => [
                        [
                            'termino' => 'hotel cerca de la feria de san marcos',
                            'destacado' => ['Lugar 4', 'en los resultados web'],
                            'texto' => 'El sitio propio del hotel compite con portales como Tripadvisor y Despegar en la búsqueda de la feria.',
                            'imagen' => 'feria',
                            'resultados' => [
                                ['sitio' => 'Tripadvisor', 'ruta' => 'tripadvisor.com.mx › HotelsNear-g153976...', 'titulo' => 'LOS 10 MEJORES hoteles cerca de Isla San Marcos', 'texto' => 'Los 10 Mejores hoteles cerca de Isla San Marcos · 1. Hotel La Mansion Suiza · 2. Hotel Casa Rosa Aguascalientes ...'],
                                ['propio' => true, 'sitio' => 'hotelfratelli.com.mx', 'ruta' => 'hotelfratelli.com.mx › hoteles-cerca-feria-san-ma...', 'titulo' => 'Hoteles Cerca de la Feria de San Marcos | Hotel Fratelli', 'texto' => 'Hotel Fratelli es uno de los mejores hoteles cerca de la Feria de San Marcos en Aguascalientes. A solo 5 minutos del recinto ferial.'],
                                ['sitio' => 'Despegar', 'ruta' => 'despegar.com.mx › hoteles › hoteles-cerca-d...', 'titulo' => 'Hoteles cerca de Feria Nacional de San Marcos, ...', 'texto' => 'Quédate en los hoteles cerca de Feria Nacional de San Marcos al mejor precio · Reserva sin pagar ahora ...'],
                            ],
                        ],
                    ],
                ],
                'Laravel' => [
                    'texto' => 'Programé el sitio con una página propia para cada uno de los siete tipos de habitación.',
                    'escena' => 'modulos',
                    'datos' => ['Sencilla' => 'cama', 'Doble' => 'cama', 'Triple' => 'cama', 'Cuádruple' => 'cama', 'Suite Jr' => 'cama', 'Master Suite' => 'cama'],
                ],
                'SEO técnico' => [
                    'texto' => 'Revisé el sitio con Semrush. Agregué datos estructurados del hotel, las habitaciones y las preguntas frecuentes, y un comando que genera el mapa del sitio.',
                    'escena' => 'estados',
                    'datos' => ['Hotel y ubicación' => ['escudo', 'Incluidos'], 'Habitaciones' => ['cama', 'Incluidas'], 'Mapa del sitio' => ['flujo', 'Automático']],
                ],
                'Reservación por WhatsApp' => [
                    'texto' => 'El botón para reservar abre el WhatsApp del hotel desde cualquier página.',
                    'escena' => 'estados',
                    'datos' => ['Elige su habitación' => ['cama', 'Paso 1'], 'Toca Reservar' => ['hoja', 'Paso 2'], 'Habla con el hotel' => ['chat', 'Paso 3']],
                ],
            ],
        ],
        [
            'arte' => 'hotel',
            'portada' => 'finca.webp',
            'tipos' => ['tiendas', 'marketing'],
            'titulo' => 'La Finca del Minero',
            'texto' => 'Sitio de un hotel colonial en el centro de Zacatecas, con reservación directa y salón de eventos.',
            'tecnologias' => 'Laravel, SEO local',
            'slug' => 'la-finca-del-minero',
            'resumen' => 'Sitio de La Finca del Minero, un hotel de cuatro estrellas en el Centro Histórico de Zacatecas. Busca que el huésped reserve directo, sin intermediarios.',
            'enlaces' => [
                'Ver La Finca del Minero' => 'https://hotellafincadelminero.com',
            ],
            'capturas' => [
                ['archivo' => 'finca.webp', 'alt' => 'Portada de La Finca del Minero.'],
            ],
            'mapa' => ['titulo' => 'De la búsqueda a la reservación directa', 'pasos' => ['Búsqueda en Google' => 'buscar', 'Respuesta a su duda' => 'ventana', 'Habitación y precio' => 'cama', 'Reservación directa' => 'chat']],
            'habilidades' => [
                'SEO local' => [
                    'texto' => 'Investigué en Semrush e hice una página para quien viaja en coche y busca hotel con estacionamiento en el centro, donde es difícil encontrar lugar.',
                    'detalle' => 'busquedas',
                    'evolucion' => [
                        'titulo' => 'En promedio, en la primera página de Google',
                        'texto' => 'El sitio aparece en la posición 5.4 en promedio. De cada 100 veces que aparece, casi 4 terminan en un clic.',
                        'imagen' => 'evolucion-finca.webp', 'alto' => 312,
                        'alt' => 'Gráfica de clics e impresiones de La Finca del Minero, estable y con un pico de impresiones a mediados de diciembre',
                        'cifras' => ['Clics' => '77', 'Impresiones' => '2,070', 'Porcentaje de clics' => '3.7 %', 'Posición media' => '5.4'],
                        'nota' => 'Azul: clics. Morado: impresiones. Search Console, todo el sitio, del 25 de octubre al 20 de diciembre de 2026.',
                    ],
                    'busquedas' => [
                        [
                            'termino' => 'hotel la finca del minero en zacatecas',
                            'destacado' => ['Lugar 1', 'en su búsqueda de marca'],
                            'texto' => 'Tráfico de marca: quien ya conoce el hotel y lo busca por su nombre encuentra primero el sitio oficial, arriba de los anuncios de otras cadenas.',
                            'imagen' => 'marca',
                            'resultados' => [
                                ['propio' => true, 'sitio' => 'Hotel La Finca del Minero', 'ruta' => 'hotellafincadelminero.com', 'titulo' => 'Hotel Zacatecas | Centro Histórico – Finca del Minero', 'texto' => 'En Hotel La Finca del Minero, en pleno Centro Histórico de Zacatecas, las habitaciones van desde 890 MXN por noche reservando directo ...'],
                                ['sitio' => 'hilton.com', 'ruta' => 'Patrocinado · hilton.com', 'titulo' => 'Hilton Hotels in Zacatecas | The Hilton Sale is Here', 'texto' => 'Save 20% or more on your stay with a Hilton Honors membership. T&Cs apply. Stay at a Hilton Hotel in Zacatecas! ...'],
                            ],
                        ],
                    ],
                ],
                'Laravel' => [
                    'texto' => 'Programé el sitio completo, con habitaciones, servicios, reservaciones y contacto.',
                    'escena' => 'modulos',
                    'datos' => ['Inicio' => 'ventana', 'Habitaciones' => 'cama', 'Servicios' => 'llave', 'Reservaciones' => 'hoja', 'Eventos' => 'campana', 'Contacto' => 'sobre'],
                ],
                'SEO técnico' => [
                    'texto' => 'Revisé el sitio con Semrush. Agregué datos estructurados del hotel y de las preguntas frecuentes, y un comando que genera el mapa del sitio.',
                    'escena' => 'estados',
                    'datos' => ['Hotel y servicios' => ['escudo', 'Incluidos'], 'Preguntas frecuentes' => ['chat', 'Incluidas'], 'Mapa del sitio' => ['flujo', 'Automático']],
                ],
                'Reservación directa' => [
                    'texto' => 'La página de reservaciones explica por qué conviene reservar con el hotel y termina en WhatsApp.',
                    'escena' => 'recibo',
                    'datos' => ['titulo' => 'Reserva directa', 'filas' => ['Intermediarios' => 'Ninguno', 'Cargos extra' => 'Ninguno'], 'sello' => 'Reservar por WhatsApp'],
                ],
            ],
        ],
    ],

    // En producción solo aparecen los elementos que ya tienen título y lugar.
    // Tomado del perfil de LinkedIn el 22 de diciembre de 2026
    'experiencia' => [
        ['periodo' => 'Febrero de 2026 a la fecha', 'titulo' => 'Desarrollador Full Stack', 'lugar' => 'Equiterm Industries', 'texto' => 'Desarrollo y mantengo el sistema de la empresa: tienda en línea, panel de administración, portal de clientes y app móvil.', 'etiquetas' => 'Laravel, MySQL, React, React Native'],
        ['periodo' => 'Enero de 2025 a enero de 2027', 'titulo' => 'Ingeniero de software Full Stack', 'lugar' => 'Mac del Norte, en remoto', 'texto' => 'Diseñé interfaces en Figma y desarrollé la tienda en línea con pagos, automatización y correo.', 'etiquetas' => 'Figma, Laravel, Google Ads'],
        ['periodo' => 'Enero de 2024 a enero de 2027', 'titulo' => 'Especialista en posicionamiento web', 'lugar' => 'Mac del Norte, en remoto', 'texto' => 'Investigué palabras clave, corregí el SEO técnico y escribí contenido para aparecer en Google.', 'etiquetas' => 'Semrush, Search Console, Google Analytics'],
        ['periodo' => 'Enero de 2023 a enero de 2027', 'titulo' => 'Especialista en marketing', 'lugar' => 'Mac del Norte, en remoto', 'texto' => 'Creé y optimicé campañas de Google Ads para conseguir prospectos, y medí su resultado.', 'etiquetas' => 'Google Ads, conversiones, remarketing'],
        ['periodo' => 'Diciembre de 2022 a la fecha', 'titulo' => 'Desarrollador Laravel', 'lugar' => 'Autónomo, en remoto', 'texto' => 'Desarrollo sitios y tiendas en línea a la medida, con pagos y conexión a otros servicios.', 'etiquetas' => 'Laravel, PHP, MySQL, JavaScript'],
    ],
    'estudios' => [
        // Falta la carrera.
        ['titulo' => 'Instituto Tecnológico de Zacatepec', 'lugar' => 'Zacatepec, Morelos'],
    ],

    'cualidades' => [
        'Liderazgo' => ['persona', 'He coordinado a otras personas y llevo proyectos de principio a fin. En Equiterm escribí 608 de los 713 commits.'],
        'Trabajo en equipo' => ['chat', 'Desarrollé Dental SaaS con otros cuatro compañeros y lo presentamos en la EXPROM 2026.'],
        'Visión de negocio' => ['grafica', 'No me quedo en el código. También mido si el sitio atrae clientes y genera ventas.'],
        'Atención al detalle' => ['escudo', 'Escribo pruebas automáticas para encontrar los errores antes que el usuario.'],
    ],

    'preguntas' => [
        '¿Qué puesto buscas?' => 'Full Stack Developer. También me interesan los puestos que combinen desarrollo con SEO o Google Ads.',
        '¿Cuándo puedes empezar?' => 'De inmediato y a tiempo completo.',
        '¿Cuánta experiencia tienes?' => 'Trabajo en desarrollo web desde diciembre de 2022 y en marketing digital desde 2023.',
        '¿Cuál es tu proyecto más grande?' => 'El sistema de Equiterm Industries. Reúne ventas, almacén, producción, servicio y finanzas en 218 tablas, y escribí 608 de sus 713 commits.',
        '¿Has trabajado en equipo?' => 'Sí. Desarrollé Dental SaaS con otros cuatro compañeros y lo presentamos en la EXPROM 2026.',
        '¿Trabajas de forma remota?' => 'Sí. Vivo en Cuernavaca, Morelos, y busco trabajo híbrido o remoto. Trabajé cuatro años a distancia con Mac del Norte.',
        '¿Puedes viajar?' => 'Sí, tengo disponibilidad para viajar.',
        '¿Con qué tecnologías trabajas?' => 'Sobre todo con Laravel, PHP y MySQL. Uso React para pantallas interactivas y React Native para apps móviles.',
        '¿Sigues estudiando?' => 'Sí, estudio en el Instituto Tecnológico de Zacatepec. Puedo trabajar a tiempo completo mientras termino.',
        '¿Qué nivel de inglés tienes?' => 'Leo documentación técnica en inglés.',
        '¿Cuánto esperas ganar?' => 'Es a tratar. Depende del puesto y sus responsabilidades, y lo podemos platicar en la entrevista.',
        '¿Usas inteligencia artificial para programar?' => 'Sí, uso Claude. Con su apoyo diseñé y programé este portafolio.',
    ],

    'usos' => [
        'Laravel y PHP' => 'Equiterm, Mac del Norte y los dos hoteles',
        'React' => 'Editor de automatizaciones y de correos en Equiterm',
        'React Native' => 'App móvil de Equiterm',
        'SEO' => 'Equiterm, Mac del Norte, Hotel Fratelli y La Finca del Minero',
        'Semrush' => 'Investigación de palabras clave y SEO técnico en esos mismos proyectos',
        'Google Ads' => 'Medición de ventas por anuncio en Equiterm',
        'Automatización' => 'Procesos con n8n en Equiterm y Mac del Norte, conectados al CRM, correo y WhatsApp',
        'Pagos' => 'Stripe y PayPal en Mac del Norte, Mercado Pago en Equiterm',
        'Figma' => 'Diseño y prototipos de pantallas',
        'QA' => 'Pruebas automáticas con PHPUnit en Equiterm y, en equipo, en Dental SaaS',
        'Desarrollo con IA' => 'Este portafolio, diseñado y programado con apoyo de Claude',
    ],
];
