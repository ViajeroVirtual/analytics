# Apex Cutlery — tienda con analítica

Tienda online en Laravel con panel de administración en Filament (`/admin`) que registra eventos de analítica (visitas, carrito, compras) y excepciones.

## Requisitos

- PHP 8.3 o superior, con la extensión `pdo_sqlite`
- Composer
- Node.js 20 o superior y npm

## Instalación

```bash
git clone https://github.com/ViajeroVirtual/analytics.git
cd analytics
composer run setup
```

`composer run setup` instala las dependencias, crea el `.env` a partir de `.env.example`, genera la clave, crea la base de datos SQLite con datos de prueba y compila los assets.

Si prefieres hacerlo paso a paso:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

> **Importante:** los assets compilados (`public/build`) no se suben al repositorio. Sin `npm run build` las páginas de la tienda dan error 500 por *Vite manifest not found*.

## Arrancar

```bash
php artisan serve
```

- Tienda: http://localhost:8000
- Panel de administración: http://localhost:8000/admin

## Usuarios de prueba

| Rol | Email | Contraseña |
| --- | --- | --- |
| Administrador | `admin@apex.test` | `password` |
| Cliente | `test@example.com` | `password` |

## Estructura

- Rutas: `routes/web.php`
- Controladores: `app/Http/Controllers`
- Vistas: `resources/views/pages` (páginas) y `resources/views/partials` (fragmentos)
- Panel Filament: `app/Filament` (recursos y widgets de analítica)
- Eventos de analítica: `app/Enums/AnalyticEvent.php` y `app/Models/Analytic.php`

## Tests

```bash
php artisan test
```

Los tests no necesitan los assets compilados.
