# El Toque de Paqui — Gestión de taller de costura

**Versión:** 1.0  
**Stack:** PHP 8.3 · Laravel 13 · Livewire 4 · Tailwind CSS · Alpine.js · SQLite / MySQL · Vite

Aplicación web privada para la gestión diaria de un taller de costura. Permite registrar clientes con sus medidas, anotar arreglos y trabajos, hacer seguimiento del estado de cada encargo (pendiente → cosiendo → listo → entregado), gestionar el inventario de materiales y consultar estadísticas financieras del negocio.

---

## Índice

1. [Características](#1-características)
2. [Arquitectura](#2-arquitectura)
3. [Estructura del proyecto](#3-estructura-del-proyecto)
4. [Tecnologías y dependencias](#4-tecnologías-y-dependencias)
5. [Base de datos — esquema completo](#5-base-de-datos--esquema-completo)
6. [Rutas de la aplicación](#6-rutas-de-la-aplicación)
7. [Componentes Livewire](#7-componentes-livewire)
8. [Instalación local (SQLite)](#8-instalación-local-sqlite)
9. [Despliegue en producción (MySQL + Nginx)](#9-despliegue-en-producción-mysql--nginx)
10. [Configuración (.env)](#10-configuración-env)
11. [Compilar el frontend](#11-compilar-el-frontend)
12. [Subir fotos a arreglos](#12-subir-fotos-a-arreglos)
13. [Operaciones habituales](#13-operaciones-habituales)
14. [Decisiones técnicas](#14-decisiones-técnicas)

---

## 1. Características

| Módulo | Funcionalidad |
|---|---|
| **Dashboard** | Vista principal con acceso rápido. Muestra el contador de arreglos pendientes y listos para recoger. |
| **Arreglos** | Registro de trabajos de costura. Estados: Pendiente → Listo → Entregado (con retroceso). Fotos adjuntas por trabajo (Spatie MediaLibrary). Botón de aviso por WhatsApp al cliente cuando el arreglo está listo. |
| **Clientes** | Ficha completa por cliente: nombre, teléfono y medidas corporales (pecho, cintura, cadera, largo en cm). Búsqueda en tiempo real. |
| **Inventario** | Control de materiales (telas, hilos, cierres, etc.) con tres estados de stock: Disponible, Poco stock, Agotado. |
| **Mi Negocio** | Analítica financiera y operativa: caja real, previsión de cobro, ticket medio, ingresos por mes (12 meses), top 5 clientes, distribución de servicios, tiempos medios de producción y recogida, pedidos por día de semana, arreglos atascados. Filtros por periodo. |
| **Autenticación** | Login con Laravel Breeze. Registro, recuperación de contraseña, verificación de email. |

---

## 2. Arquitectura

```
Navegador (móvil / ordenador)
        │
        │  HTTPS
        ▼
     Nginx / Apache
        │
        ├──► /           →  public/index.php  (Laravel)
        │                   ├── Livewire (PHP full-stack, sin API REST separada)
        │                   ├── Blade templates + Tailwind CSS + Alpine.js
        │                   └── Vite-compiled assets (public/build/)
        │
        └──► /storage/   →  public/storage/ (fotos adjuntas, symlink)

Laravel ←──► MySQL (producción) / SQLite (desarrollo)
```

Livewire gestiona la reactividad sin necesidad de una API REST separada. Cada componente PHP maneja su propia lógica y renderiza su vista Blade. Los cambios de estado se envían al servidor por XHR y Livewire actualiza el DOM automáticamente.

---

## 3. Estructura del proyecto

```
el-toque-de-paqui/
├── app/
│   ├── Http/
│   │   ├── Controllers/Auth/           — controladores de autenticación (Breeze)
│   │   └── Requests/
│   ├── Livewire/
│   │   ├── Analytics/Analytics.php     — estadísticas y KPIs
│   │   ├── Clients/ManageClients.php   — CRUD de clientes + medidas
│   │   ├── Dashboard.php               — panel principal con contadores
│   │   ├── Inventory/ManageInventory.php — gestión de materiales
│   │   └── Jobs/
│   │       ├── CreateJob.php           — nuevo arreglo (multi-item + fotos)
│   │       └── ManageJobs.php          — listado y cambio de estado
│   ├── Models/
│   │   ├── Client.php
│   │   ├── Job.php                     — arreglo + Spatie MediaLibrary
│   │   ├── Material.php
│   │   └── User.php
│   └── View/Components/
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php      — cola (tabla queue_jobs)
│   │   ├── 2026_01_01_000001_create_clients_table.php
│   │   ├── 2026_01_01_000002_create_sewing_jobs_table.php
│   │   ├── 2026_01_01_000003_create_materials_table.php
│   │   └── 2026_05_30_013734_add_ready_delivered_at_to_jobs_table.php
│   └── seeders/DatabaseSeeder.php
├── public/
│   ├── index.php                       — entrada de la aplicación
│   ├── .htaccess
│   └── build/                          — assets compilados (NO en repo, generar con npm run build)
├── resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
│       ├── auth/                       — vistas de login/registro
│       ├── components/                 — componentes Blade reutilizables
│       ├── layouts/                    — layouts app y guest
│       └── livewire/                   — vistas de componentes Livewire
│           ├── analytics/analytics.blade.php
│           ├── clients/manage-clients.blade.php
│           ├── dashboard.blade.php
│           ├── inventory/manage-inventory.blade.php
│           └── jobs/create-job.blade.php, manage-jobs.blade.php
├── routes/
│   ├── web.php                         — rutas de la aplicación
│   └── auth.php                        — rutas de autenticación (Breeze)
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
├── tailwind.config.js
└── vite.config.js
```

---

## 4. Tecnologías y dependencias

### PHP / Laravel (`composer.json`)

| Paquete | Versión | Función |
|---|---|---|
| **PHP** | ^8.3 | Lenguaje del servidor |
| **laravel/framework** | ^13.7 | Framework web |
| **livewire/livewire** | ^4.3 | Componentes PHP full-stack reactivos |
| **laravel/breeze** | ^2.4 | Scaffolding de autenticación |
| **spatie/laravel-medialibrary** | ^11.22 | Gestión de archivos adjuntos (fotos de arreglos) |
| **blade-ui-kit/blade-heroicons** | ^2.7 | Iconos SVG Heroicons en Blade |
| **laravel/tinker** | ^3.0 | REPL interactivo |

### JavaScript (`package.json`)

| Paquete | Versión | Función |
|---|---|---|
| **vite** | ^8.0 | Bundler y servidor de desarrollo |
| **laravel-vite-plugin** | ^3.1 | Integración Vite con Laravel |
| **tailwindcss** | ^3.1 | Framework CSS utility-first |
| **@tailwindcss/forms** | ^0.5 | Plugin para estilos de formularios |
| **alpinejs** | ^3.4 | Reactividad JS mínima |
| **axios** | ^1.16 | Cliente HTTP (usado por Livewire) |

---

## 5. Base de datos — esquema completo

### Diagrama de relaciones

```
users ─────────────────────────────────────────────────────┐
                                                            │ (auth)
clients ──────────────────────────────────────────┐        │
   │                                               │        │
   │ 1:N                                           │        │
   ▼                                               │        │
 jobs ─────────────────── media (Spatie)           │        │
  (arreglos de costura)                            │        │
                                                   │        │
materials ─────────────────────────────────────────┘        │
                                                            │
sessions / password_reset_tokens / cache ───────────────────┘
```

### `users`
```sql
id, name, email (unique), email_verified_at, password, remember_token, timestamps
```

### `clients`
Ficha de cliente con medidas corporales en centímetros.
```sql
id, name, phone, notes,
chest (pecho), waist (cintura), hips (cadera), length (largo),
timestamps
```

### `jobs`
Arreglos y trabajos de costura. Esta tabla usa el nombre `jobs`; la tabla de colas se renombró a `queue_jobs` para evitar el conflicto (ver sección 14).
```sql
id,
client_id  FK → clients(id) CASCADE DELETE,
title,                     -- descripción corta del arreglo
description,
status     DEFAULT 'pending',  -- pending | sewing | ready | delivered
price      DECIMAL(8,2),
delivery_date DATE nullable,   -- fecha de entrega acordada con el cliente
notes,
ready_at   TIMESTAMP nullable, -- cuando se marcó como listo
delivered_at TIMESTAMP nullable, -- cuando se entregó
timestamps

Ciclo de vida:
  pending (naranja) → ready (verde) → delivered (gris)
  Cualquier estado puede retrocedera pending o ready.
```

### `materials`
Inventario del taller.
```sql
id, name, stock_status DEFAULT 'good',  -- good | warning | critical
timestamps
```

### `media` (Spatie MediaLibrary)
Tabla gestionada automáticamente por el paquete. Almacena las fotos adjuntas a los arreglos.
```bash
# Publicar y ejecutar la migración de Spatie:
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"
php artisan migrate
```
- Relación polimórfica: `model_type = App\Models\Job`, colección `photos`
- Ficheros en `storage/app/public/{job_id}/`

### Tablas del sistema (Laravel)
`sessions`, `cache`, `cache_locks`, `queue_jobs` (colas, renombrada de `jobs`), `job_batches`, `failed_jobs`, `password_reset_tokens`

---

## 6. Rutas de la aplicación

Todas requieren autenticación (`middleware: auth`).

| URL | Componente Livewire | Descripción |
|---|---|---|
| `/` | — | Redirige a `/dashboard` |
| `/dashboard` | `Dashboard` | Panel principal |
| `/trabajos/nuevo` | `Jobs\CreateJob` | Formulario de nuevo arreglo |
| `/trabajos` | `Jobs\ManageJobs` | Listado y cambio de estado |
| `/clientes` | `Clients\ManageClients` | CRUD de clientes |
| `/inventario` | `Inventory\ManageInventory` | Gestión de materiales |
| `/estadisticas` | `Analytics\Analytics` | Estadísticas del negocio |

Rutas de autenticación (Breeze): `/login`, `/register`, `/forgot-password`, `/reset-password`, `/verify-email`, `/logout`

---

## 7. Componentes Livewire

### `Dashboard`
Consulta `pending` y `ready` counts. Botones de acceso rápido a todas las secciones.

### `Jobs\CreateJob`
- Crea **varios arreglos a la vez** para el mismo cliente (array `$items`)
- Cada item: título, precio, fecha de entrega opcional, foto opcional
- Validación: cliente obligatorio, título mínimo 3 chars, precio numérico

### `Jobs\ManageJobs`
- Filtro por estado: pending / ready / delivered
- `changeStatus($id, $newStatus)` gestiona las marcas de tiempo `ready_at` y `delivered_at`
- Borrado con confirmación en dos pasos
- Botón WhatsApp para avisar al cliente cuando el arreglo está listo:
  ```
  https://wa.me/{phone}?text=Hola+{cliente},+ya+puedes+pasar+a+recoger+tu+arreglo...
  ```

### `Clients\ManageClients`
- Búsqueda en tiempo real (nombre + teléfono)
- Alta y edición en el mismo componente (`$editingClientId`)
- Medidas corporales opcionales

### `Inventory\ManageInventory`
- Añadir/borrar materiales
- Cambio directo de estado de stock: `good` → `warning` → `critical`

### `Analytics\Analytics`

**KPIs:**
- `$cajaReal` — sum(price) de arreglos entregados en el periodo
- `$previsionCobro` — sum(price) de pending + sewing + ready
- `$ticketMedio` — avg(price) de entregados
- `$totalArreglosEntregados` — count de entregados

**Gráficas:**
- Ingresos por mes (últimos 12 meses)
- Top 5 clientes por facturación
- Distribución de servicios (bajos, cremalleras, vestidos, pantalones, faldas, chaquetas, abrigos, mangas, otros) — clasificación por palabras clave en el título

**Métricas operativas:**
- Tiempo medio de producción: AVG días entre `created_at` y `ready_at`
- Tiempo medio de recogida: AVG días entre `ready_at` y `delivered_at`
- Arreglos atascados: status = `ready` con más de 7 días sin movimiento
- Pedidos por día de semana (distribución semanal, Lun–Dom)

**Filtros:** Hoy / Semana / Mes / Año / Todos / Personalizado (rango de fechas)

---

## 8. Instalación local (SQLite)

### Requisitos
- PHP 8.3+ con: `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `fileinfo`
- Composer 2.x
- Node.js 20+ y npm

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/tu_usuario/el-toque-de-paqui.git
cd el-toque-de-paqui

# 2. Instalar dependencias PHP
composer install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos SQLite y ejecutar migraciones
touch database/database.sqlite
php artisan migrate

# 5. Publicar y ejecutar las migraciones de Spatie MediaLibrary
php artisan vendor:publish \
  --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" \
  --tag="medialibrary-migrations"
php artisan migrate

# 6. Enlace simbólico para el almacenamiento de fotos
php artisan storage:link

# 7. Compilar assets
npm install
npm run build

# 8. Crear el primer usuario
php artisan tinker
>>> App\Models\User::create([
...   'name' => 'Tu nombre',
...   'email' => 'tu@email.com',
...   'password' => bcrypt('tu_contraseña')
... ]);
>>> exit

# 9. Arrancar el servidor
php artisan serve
```

Disponible en `http://localhost:8000`.

Para desarrollo con hot-reload:
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

O todo a la vez:
```bash
composer run dev
```

---

## 9. Despliegue en producción (MySQL + Nginx)

### Requisitos del servidor
- PHP 8.3+ con: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `fileinfo`, `gd` o `imagick`
- MySQL 8.0+ o MariaDB 10.6+
- Nginx (document root apunta a `public/`)
- Composer, Node.js (para compilar)

### Paso 1 — Base de datos

```sql
CREATE DATABASE nombre_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'usuario'@'localhost' IDENTIFIED BY 'contraseña';
GRANT ALL PRIVILEGES ON nombre_bd.* TO 'usuario'@'localhost';
FLUSH PRIVILEGES;
```

### Paso 2 — Despliegue

```bash
git clone https://github.com/tu_usuario/el-toque-de-paqui.git costura
cd costura

composer install --no-dev --optimize-autoloader

cp .env.example .env
# Editar .env: APP_ENV=production, APP_DEBUG=false, APP_URL, DB_*
php artisan key:generate
```

### Paso 3 — Variables de entorno de producción

```env
APP_NAME="El Toque de Paqui"
APP_ENV=production
APP_KEY=           # generado con php artisan key:generate
APP_DEBUG=false
APP_URL=https://tu-dominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_bd
DB_USERNAME=usuario
DB_PASSWORD=contraseña

FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=database
```

### Paso 4 — Migraciones y storage

```bash
php artisan migrate --force

php artisan vendor:publish \
  --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" \
  --tag="medialibrary-migrations"
php artisan migrate --force

php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Paso 5 — Compilar assets

```bash
npm install
npm run build
```

### Paso 6 — Nginx

> El document root **DEBE apuntar a `public/`**, no a la raíz del proyecto.

```nginx
server {
    listen 443 ssl;
    server_name tu-dominio.com;

    root /var/www/costura/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### Paso 7 — Permisos

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### Paso 8 — Crear el primer usuario

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@tu-dominio.com', 'password' => bcrypt('contraseña')]);
```

---

## 10. Configuración (.env)

| Variable | Valor por defecto | Descripción |
|---|---|---|
| `APP_NAME` | `"El Toque de Paqui"` | Nombre en la UI |
| `APP_ENV` | `local` | `production` en servidor |
| `APP_KEY` | — | Generar con `php artisan key:generate` |
| `APP_DEBUG` | `true` | Siempre `false` en producción |
| `APP_URL` | `http://localhost` | URL pública |
| `DB_CONNECTION` | `sqlite` | `sqlite` (dev) o `mysql` (producción) |
| `DB_DATABASE` | — | Nombre BD MySQL |
| `DB_USERNAME` | — | Usuario MySQL |
| `DB_PASSWORD` | — | Contraseña MySQL |
| `FILESYSTEM_DISK` | `public` | Almacenamiento de fotos |
| `QUEUE_CONNECTION` | `sync` | `sync` — la app no usa colas asíncronas |
| `SESSION_DRIVER` | `database` | Sesiones en BD |

---

## 11. Compilar el frontend

```bash
# Instalar dependencias
npm install

# Desarrollo (hot-reload, source maps)
npm run dev

# Producción (minificado, hash en nombres de fichero)
npm run build
```

Los assets se guardan en `public/build/` (en `.gitignore`, generar en cada despliegue).

---

## 12. Subir fotos a arreglos

El modelo `Job` implementa `HasMedia` de Spatie MediaLibrary. Las fotos se guardan en la colección `photos`.

**Flujo:**
1. En `CreateJob`, el usuario elige una foto por item con `WithFileUploads` de Livewire
2. Al guardar: `$job->addMedia($tmpPath)->toMediaCollection('photos')`
3. Acceso: `$job->getFirstMediaUrl('photos')`

**Requisitos:** `FILESYSTEM_DISK=public` en `.env` + `php artisan storage:link`

---

## 13. Operaciones habituales

### Crear un usuario
```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Nombre', 'email' => 'email@dom.com', 'password' => bcrypt('pass')]);
```

### Cambiar contraseña de usuario
```bash
php artisan tinker
>>> $u = App\Models\User::where('email', 'email@dom.com')->first();
>>> $u->update(['password' => bcrypt('nueva_pass')]);
```

### Consultar arreglos pendientes (MySQL)
```sql
SELECT j.id, c.name AS cliente, j.title, j.price, j.delivery_date
FROM jobs j JOIN clients c ON j.client_id = c.id
WHERE j.status = 'pending'
ORDER BY j.delivery_date ASC;
```

### Resumen financiero del mes
```sql
SELECT COUNT(*) AS arreglos, SUM(price) AS total, AVG(price) AS ticket_medio
FROM jobs
WHERE status = 'delivered'
  AND MONTH(delivered_at) = MONTH(CURDATE())
  AND YEAR(delivered_at) = YEAR(CURDATE());
```

### Limpiar caché tras cambios en producción
```bash
php artisan config:clear && php artisan route:clear && php artisan view:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

### Ver logs de la aplicación
```bash
tail -f storage/logs/laravel.log
```

---

## 14. Decisiones técnicas

### Livewire en lugar de API REST + SPA
La app es usada por una persona en un móvil. Livewire elimina la necesidad de una API REST separada: cada componente PHP es autocontenido. Sin fetch manual, sin estados de React, sin stores. El código PHP habitual de Laravel (Eloquent, validaciones) funciona directamente en los componentes.

### Tabla `jobs` y el conflicto con la cola de Laravel
Laravel reserva la tabla `jobs` para su sistema de colas. El modelo `App\Models\Job` también mapea a `jobs` por convención. Para resolver este conflicto sin renombrar el modelo de dominio, se renombró la tabla de colas a `queue_jobs` en `config/queue.php`:
```php
'table' => env('DB_QUEUE_TABLE', 'queue_jobs'),
```
La migración `0001_01_01_000002` se modificó en consecuencia. Con `QUEUE_CONNECTION=sync` la cola no usa tabla alguna, pero la configuración queda lista por si se necesitan colas en el futuro.

### Spatie MediaLibrary para las fotos de arreglos
Una costurera necesita adjuntar fotos del trabajo antes/después. Spatie MediaLibrary gestiona el almacenamiento, las URLs y las conversiones de imagen sin código manual de uploads, y tiene integración nativa con Livewire `WithFileUploads`.

### WhatsApp directo desde la lista de arreglos
El botón "Avisar WhatsApp" genera la URL `https://wa.me/{phone}?text=...` con mensaje preescrito. Al tocarlo desde el móvil, abre WhatsApp con el mensaje listo. No requiere ninguna API de WhatsApp ni configuración adicional.

### Diseño para uso con los dedos
La interfaz usa botones y texto de gran tamaño (`text-4xl`, padding grande, `rounded-[4.5rem]`) pensado para ser usado con los dedos mientras se trabaja en el taller, sin necesidad de precisión.
