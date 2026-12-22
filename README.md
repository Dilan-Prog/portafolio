# Portafolio de Dilan Yovani Garcia Gonzalez

Mi portafolio personal: desarrollo full stack, SEO y SEM. Hecho con Laravel 10, Blade, CSS y JavaScript, sin base de datos.

## Dónde está cada cosa

- Textos y datos: `config/portafolio.php`
- Páginas: `resources/views`
- Diseño: `public/css/portafolio.css`
- CV: se edita en `resources/cv/cv.html` y se publica en `public/cv`

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Pruebas

```bash
vendor/bin/phpunit
```

## Publicación

En un hosting compartido el repositorio va en `public_html`. El `.htaccess` de la raíz envía todo a `public`. En el servidor el `.env` lleva `APP_ENV=production` y `APP_DEBUG=false`.
