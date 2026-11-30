# Actividades Complementarias ITO

Sistema web para administrar las **actividades complementarias** del Instituto Tecnológico de
Oaxaca: catálogo de departamentos, carreras, instructores y alumnos; actividades con grupos y
horarios; inscripción de alumnos y calificaciones; dashboards por rol y reportes administrativos.

Cada persona entra con un **rol** y opera solo lo que le corresponde: el administrador ve todo, el
coordinador gestiona a los instructores de su departamento, el instructor consulta sus grupos y
califica a sus alumnos, y el alumno se inscribe y consulta su calificación.

## Estado del proyecto

| Sprint | Alcance | Estado |
|---|---|---|
| 1 | Usuarios, roles y permisos + acceso por departamento | **Entregado** (2026-10-17) |
| 2 | Catálogos: departamentos, carreras, ubicaciones y semestres | **Entregado** (2026-10-17) |
| 3 | Actividades, grupos y horarios | **Entregado** (2026-10-20) |
| 4 | Inscripción de alumnos | **Entregado** (2026-11-03) |
| 5 | Calificaciones y créditos | **Entregado** (2026-11-03) |
| 6 | Dashboards por rol y reportes | **Entregado** (2026-11-17) |
| 7 | Generación de documentos (CSV y PDF) | **Entregado** (2026-11-17) |

## Documentación

Toda la documentación vive en [`docs/`](docs/):

- [`docs/README.md`](docs/README.md) — índice, stack, comandos y cuentas de prueba
- [`docs/contexto.md`](docs/contexto.md) — modelo de datos, reglas de negocio y decisiones técnicas
- [`docs/convenciones.md`](docs/convenciones.md) — cómo trabajar en el repositorio
- [`docs/bitacora.md`](docs/bitacora.md) — registro de todos los cambios
- [`docs/sprints/`](docs/sprints/) — un documento por sprint
- [`CHANGELOG.md`](CHANGELOG.md) — historial de cambios para quien usa el sistema

Además, en la raíz: [`PRODUCT.md`](PRODUCT.md) (qué es el producto), [`DESIGN.md`](DESIGN.md)
(guía de diseño visual) y [`CONTRIBUTING.md`](CONTRIBUTING.md) (cómo contribuir).

## Requisitos

- PHP 8.4.1 o superior (en local: 8.5 vía [Herd Lite](https://herd.laravel.com))
- Composer 2
- Node.js 20 o superior y npm
- MySQL 8 (motor de la aplicación; las pruebas corren en SQLite en memoria)

## Instalación

```sh
composer install
npm install

cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

php artisan migrate:fresh --seed
npm run build

php artisan serve           # http://localhost:8000
```

El `.env.example` viene configurado con SQLite para arrancar rápido; para trabajar con MySQL 8
(igual que producción) ajusta `DB_*` como indica [`docs/contexto.md`](docs/contexto.md).

**Alternativa sin instalar PHP ni MySQL:** Docker. Ver
[`docs/contenedor.md`](docs/contenedor.md) (`docker compose up -d --build`, http://localhost:8080).

## Cuentas de prueba

Solo fuera de producción. Contraseña: `Actividades2026`

| Correo | Rol | Alcance |
|---|---|---|
| admin@gmail.com | administrador | Todo el sistema |
| coordinador@gmail.com | coordinador | Instructores, actividades, grupos, inscripciones y calificaciones de «Sistemas y Computación» |
| instructor@gmail.com | instructor | Consulta sus grupos y califica a sus alumnos |
| alumno@gmail.com | alumno | Actividades y grupos de su carrera (solo lectura), inscripciones y su calificación en el historial |

> La demo de Railway agrega más cuentas con `DatosDemostracionSeeder` (un coordinador por
> departamento, 12 instructores y 240 alumnos). Todas usan `Actividades2026`.

## Pruebas

```sh
php artisan test             # 329 pruebas
vendor\bin\pint --test       # estilo de código
```

## Stack

Laravel 13 · PHP 8.4.1+ · MySQL 8 (SQLite en pruebas) · `spatie/laravel-permission` 8.3 ·
`barryvdh/laravel-dompdf` 3.1 · Pest 5 · Tailwind CSS 4 (Vite)

## Repositorio

`https://github.com/EdwinJMtz19/Actividades_Complemetarias_ITO`
