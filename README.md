# Mini CMS

CMS construido con Laravel 12 para gestionar el contenido de un sitio web a través de un panel de administración. Permite editar textos, imágenes y productos desde una interfaz visual con previsualizaciones en tiempo real.

## Características

- **Landing page editable** — Secciones Hero, Beneficios, Productos y CTA configurables desde el admin
- **Gestión de productos** — CRUD completo con imágenes, precios, orden y flag de destacado
- **Subida de imágenes** — JPEG, PNG y WebP con limpieza automática al actualizar o eliminar
- **Autenticación** — Login con rate limiting (5 intentos / 5 min)
- **Previsualizaciones en tiempo real** — Los cambios se reflejan al instante en la vista previa del admin

## Stack

- PHP 8.2+ / Laravel 12
- SQLite
- Tailwind CSS 4
- Vite 7

## Instalación

```bash
git clone <repo-url> && cd cms
composer setup
```

Esto instala dependencias, genera la app key, ejecuta migraciones y compila assets.

Para crear un usuario administrador:

```bash
php artisan tinker
> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')]);
```

## Desarrollo

```bash
composer dev
```

Inicia concurrentemente: servidor Laravel (:8000), queue listener, logs con Pail y Vite con hot reload.

## Comandos útiles

| Comando | Descripción |
|---------|-------------|
| `composer dev` | Servidor de desarrollo completo |
| `composer test` | Ejecutar tests con Pest |
| `./vendor/bin/pint` | Formateo de código (PSR-12) |
| `npm run build` | Build de producción |

## Rutas principales

| Método | URI | Descripción |
|--------|-----|-------------|
| GET | `/` | Landing page |
| GET | `/login` | Inicio de sesión |
| GET | `/administrador` | Panel de administración |
| GET | `/administrador/productos` | Gestión de productos |

## Estructura

```
app/
├── Http/Controllers/
│   ├── AdminController.php      # Gestión del contenido del sitio
│   ├── AuthController.php       # Autenticación con rate limiting
│   └── ProductController.php    # CRUD de productos
├── Models/
│   ├── Config.php               # Key-value store para configuración
│   └── Product.php              # Modelo de productos
resources/views/
├── admin/                       # Vistas del panel de administración
├── auth/                        # Login
└── home.blade.php               # Landing page
```
