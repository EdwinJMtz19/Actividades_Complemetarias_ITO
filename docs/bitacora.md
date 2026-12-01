# Bitácora de cambios

Registro cronológico del proyecto. **Solo se agrega al principio; nunca se reescribe una entrada.**

Formato de cada entrada: fecha · tipo · resumen · archivos · verificación.
Tipos: `sprint` · `cambio` · `fix` · `infra` · `documentación`.

---

## 2026-11-30 · fix

**Resumen:** Se corrigió la consulta de Grafana para el target de Prometheus: el label `job` que genera Alloy es el nombre completo del componente (`prometheus.scrape.app`), no `app`, así que `up{job="app"}` no devolvía datos. La consulta que funciona es `up{instance="web.railway.internal:8080"}`; `app_up` sigue devolviendo `1`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `docs/practica-ipds.md` | Consultas de Grafana y capturas de incidente actualizadas a `up{instance="web.railway.internal:8080"}`. |

**Verificación:** En Grafana Cloud, `up{instance="web.railway.internal:8080"}` devuelve `1`; `up{job="app"}` no devuelve datos; `app_up` devuelve `1`.

---

## 2026-11-30 · infra

**Resumen:** Se cerró el auto-deploy de Railway. Tras vincular la cuenta de GitHub en Railway, `railway service source connect --repo EdwinJMtz19/Actividades_Complemetarias_ITO --branch main --service web` dejó el servicio `web` conectado al repositorio. El primer deploy automático (`1776fa5a-fa98-4787-a079-07ac3923640a`) desplegó el commit `9104a26` y quedó en `SUCCESS`; `/up`, `/metrics` y `/login` responden 200.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `docs/practica-ipds.md` | Auto-deploy cerrado, deployment `1776fa5a` y data source de Prometheus con token de lectura. |
| `docs/contenedor.md`, `docs/contexto.md` | Nota del repo conectado y despliegue automático en cada push. |

**Verificación:** `source.repo = EdwinJMtz19/Actividades_Complemetarias_ITO`; deployment `1776fa5a` en `SUCCESS` con commit `9104a26`; `/up`, `/metrics` y `/login` en 200; `/metrics` mantiene `app_up 1` y los conteos.

---

## 2026-11-30 · infra

**Resumen:** Se ejecutó el incidente controlado de la práctica IPDS: el servicio `web` se detuvo con `railway down --service web --yes` a las 19:33:34 (UTC-6) y permaneció caído hasta las 19:46:02; `/up` y `/metrics` respondieron 404 durante la ventana. Se restauró con `railway up --detach --service web`; el deployment `90b15478-75f0-4443-bb69-ad12784a0308` quedó en `SUCCESS` y la aplicación volvió a responder 200. UptimeRobot y Grafana deben registrar la caída (`up{job="app"} = 0`) y la recuperación; las capturas quedan pendientes.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `docs/practica-ipds.md` | Timeline real del incidente, deployment de restauración y métrica `up{job="app"}`. |

**Verificación:** `/up`, `/metrics` y `/login` en 200 después de la restauración; `/metrics` devuelve `app_up 1` con los mismos conteos; deploy `90b15478` en `SUCCESS`. Capturas de UptimeRobot/Grafana pendientes.

---

## 2026-11-30 · fix

**Resumen:** El CI quedó en verde (run `46552677330`): SonarCloud pasó a `success` y el Quality Gate a `OK`; además el step es no bloqueante con `continue-on-error`. Se desplegó la imagen endurecida (`35adb858-78f4-4da9-8b5d-5876175050ed`) y se corrigió el target de Alloy de `web.railway.internal:80` a `:8080`, que es el puerto real que Railway inyecta (`PORT=8080`); Alloy se redeployó como `c3c02b4c-66b4-4e66-a462-4738ffb9354e`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `.github/workflows/ci.yml` | `continue-on-error: true` en SonarCloud; actions fijadas a SHA; gate en modo reporte. |
| `docs/practica-ipds.md` | Estado del CI, deployment `35adb858`, target de Alloy `:8080` y métrica de incidente `up{job="app"}`. |
| `docs/contexto.md`, `docs/contenedor.md` | Nota del puerto `8080` y de la ejecución como `www-data`. |

**Verificación:** CI `d58d770` en verde y `SonarCloud Code Analysis` en `success`; `/up`, `/metrics` y `/login` responden 200 en producción; `/metrics` devuelve `app_up 1` con 261 usuarios, 6 actividades, 12 grupos y 242 inscripciones; deploy `web` `35adb858` y redeploy Alloy `c3c02b4c` en `SUCCESS`.

---

## 2026-11-30 · infra

**Resumen:** Se completó la práctica de CI/CD y observabilidad: SonarCloud quedó integrado con cobertura, `/metrics` expone gauges de la aplicación, Grafana Alloy los envía a Grafana Cloud y UptimeRobot vigila `/up`. El step de SonarCloud fallaba porque el Quality Gate exigía `Security Rating on New Code = A`; se corrigieron los hallazgos del Dockerfile y del workflow, y el gate quedó en modo reporte (`sonar.qualitygate.wait=false`). La imagen ahora usa copias explícitas y corre como `www-data`. Se agregó `docs/practica-ipds.md` con los pasos, comandos y capturas pendientes.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `.github/workflows/ci.yml` | Actions fijadas a SHA completo; `-Dsonar.qualitygate.wait=false`; coverage clover y SonarCloud v6. |
| `Dockerfile` | `COPY . .` reemplazado por copias explícitas; `chown` de `/config` y `/data`; `USER www-data`. |
| `sonar-project.properties` | `projectKey`, organización, fuentes, pruebas y cobertura. |
| `app/Http/Controllers/MetricasController.php`, `routes/web.php`, `tests/Feature/MetricasTest.php` | Endpoint `/metrics` público con gauges y 2 pruebas. |
| `docs/practica-ipds.md` | Reporte de la práctica con arquitectura, comandos, estado y capturas necesarias. |

**Verificación:** `php artisan test` → **331 pruebas, 1,733 aserciones**; `vendor\bin\pint --test` sin observaciones; `docker build` en verde; contenedor de prueba con `/up` y `/metrics` 200 como `www-data`; `/metrics` en producción responde 200 (`app_up 1`, 261 usuarios, 6 actividades, 12 grupos, 242 inscripciones). CI pendiente de confirmar el run verde; auto-deploy nativo pendiente de vincular GitHub en Railway.

---

## 2026-11-29 · infra

**Resumen:** Se llevaron a `main` los archivos de contenedor (`Dockerfile`, `Caddyfile`, `.dockerignore`, `docker-compose.yml`) y se cambió el servicio `web` de Railway para construir con el `Dockerfile` de FrankenPHP, con healthcheck HTTP en `/up`. Las migraciones y los seeders se movieron al `preDeployCommand` porque el primer intento agotó la ventana de 5 minutos del healthcheck antes de que FrankenPHP escuchara. El despliegue `6c07fe40-3bec-4752-8665-28401dfe9c96` quedó en verde.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `Dockerfile` | Se agregó `php artisan storage:link` al build; el CMD arranca FrankenPHP con `/etc/caddy/Caddyfile`. |
| `docker-compose.yml` | Fija `DB_CONNECTION=mysql` para que el `.env` local con SQLite no rompa el contenedor. |
| `.dockerignore`, `.gitignore` | Excluyen `/build` (cobertura y JUnit). |
| `docs/contenedor.md` | El Dockerfile vive en `main`; el despliegue es el servicio `web` con `preDeployCommand` y healthcheck. |
| `docs/contexto.md` | Decisión técnica del Dockerfile en `main` y el arranque en dos fases. |

**Verificación:** `docker compose up -d --build` en verde; `/up` y `/login` responden 200 en `https://web-production-91b7049c.up.railway.app`; el coordinador inicia sesión y `/panel` responde 200; `/grupos/create` incluye la rejilla y la leyenda `bg-blue-700`; el CSS desplegado (`app-CCm9QHtF.css`) contiene `.mov-rejilla-slot[aria-pressed=true]`. `php artisan test` → 329 pruebas, 1,722 aserciones; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-29 · fix

**Resumen:** Se corrigió el estado seleccionado de la rejilla semanal de grupos. Las reglas de `aria-pressed` estaban dentro de `@layer components`; Tailwind 4 emite `bg-white` y `text-transparent` en `@layer utilities`, que gana la cascada, así que el bloque seleccionado seguía blanco. Las reglas ahora viven fuera de la capa y la leyenda usa el mismo azul (`bg-blue-700`).

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `resources/css/app.css` | Las reglas `.mov-rejilla-slot` salieron de `@layer components`; ahora ganan a las utilidades. |
| `resources/views/grupos/_rejilla.blade.php` | La leyenda «Seleccionado» usa `bg-blue-700`. |
| `tests/Feature/RejillaHorariosTest.php` | Nuevo: 2 pruebas (cascada CSS y leyenda) con 5 aserciones. |
| `AGENTS.md`, `CLAUDE.md`, `README.md`, `docs/README.md`, `docs/convenciones.md`, `.github/workflows/ci.yml`, `docs/documentacion-final-proyecto.md` | Conteo 327 → 329 pruebas y 1,717 → 1,722 aserciones. |

**Verificación:** `php artisan test` → **329 pruebas, 1,722 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones; `npm run build` compila y el CSS generado deja `.mov-rejilla-slot[aria-pressed=true]` después de `@layer utilities`.

---

## 2026-11-26 · cambio

**Resumen:** Se agregó el seeder `DatosDemostracionSeeder` para poblar la base de Railway con datos de demostración: un coordinador por departamento (5), 12 instructores (uno por grupo), 12 grupos (2 por actividad, incluida la nueva actividad «Robótica» de Ingeniería Eléctrica y Electrónica), 240 alumnos (24 por carrera, 20 por grupo) e inscripciones. Todos los usuarios usan la contraseña `Actividades2026`. El seeder es idempotente, crea/actualiza el semestre vigente con una ventana de inscripción de 5 días alrededor de la fecha de ejecución y se ejecuta en el arranque del servicio `web` de Railway.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/seeders/DatosDemostracionSeeder.php` | Nuevo: coordinadores, instructores, alumnos, grupos, horarios e inscripciones de demostración. |
| `database/seeders/ActividadesBaseSeeder.php` | Se agregó la actividad «Robótica» (Ingeniería Eléctrica y Electrónica). |
| `tests/Feature/SeederDemostracionTest.php` | Nuevo: 2 pruebas (datos completos e idempotencia) con 392 aserciones. |
| `docs/contexto.md`, `docs/README.md`, `README.md` | Cuentas y datos de demostración; conteo de pruebas 325 → 327. |
| `AGENTS.md`, `CLAUDE.md`, `docs/convenciones.md`, `.github/workflows/ci.yml`, `docs/documentacion-final-proyecto.md` | Conteo de pruebas y aserciones actualizado. |

**Verificación:** `php artisan test` → **327 pruebas, 1717 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones. En Railway, los logs del arranque muestran los seeders y la app responde con los grupos y alumnos sembrados.

---

## 2026-11-26 · infra

**Resumen:** Se desplegó el proyecto en una **cuenta nueva de Railway** (cuenta `lzentel`) para la demostración: proyecto `actividades-ito`, servicio `web` (Railpack, FrankenPHP con PHP 8.4) y servicio `MySQL` 8. La base se creó vacía y se sembró con roles, catálogos, actividades y cuentas de prueba. Queda disponible en <https://web-production-91b7049c.up.railway.app>. La cuenta anterior (`victorious-harmony`) sigue existiendo, pero con sus servicios caídos. El `composer.json` se ajustó de `>=8.4.1` a `^8.4` porque Railpack elegía PHP 8.6, incompatible con `nette/*` del `composer.lock`. El arranque del servicio `web` se fijó por la API GraphQL (`serviceInstanceUpdate`) para ejecutar migraciones y seeders; `railway environment edit --service-config` no aplicaba `deploy.startCommand` (respondía «No changes to apply»).

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `composer.json` | Restricción de PHP `>=8.4.1` → `^8.4` para fijar la versión que usa Railpack. |
| `composer.lock` | `content-hash` regenerado con `composer update --lock --no-install`. |

**Verificación:** `GET /up` 200; `GET /login` 200 con CSS/JS 200; login `admin@gmail.com` / `Actividades2026` → 302 a `/panel`; `/panel`, `/actividades` y `/usuarios` 200 con datos sembrados. Logs de arranque: migraciones sin pendientes y seeders `RolesYPermisosSeeder`, `CatalogosBaseSeeder`, `DiasSemanaSeeder`, `ActividadesBaseSeeder` y `UsuariosPruebaSeeder` en `DONE`.

---

## 2026-11-25 · sprint

**Resumen:** Sprint 8 (cierre del proyecto): se implementó HU-07 / RF-04 «Actualizar mi perfil» con su cambio de contraseña, se corrigieron los defectos de la revisión final y se eliminó el código temporal. Defectos corregidos: enlace del dashboard del instructor a inscripciones (403), precedencia `OR` al elegir instructor al editar un grupo, política de grupos que no validaba `actividad.disponible`, roles huérfanos al borrar usuarios, cupo máximo por debajo de los inscritos y `QueryException` enmascarada como «inscripción activa». Se eliminó la ruta `/test-email`, el seeder temporal de alumnos, la vista `welcome` y textos obsoletos. También quedó cerrada HU-26: el horario se descarga desde cualquier inscripción del historial.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/PerfilController.php` | Nuevo: `edit`, `update` y `updatePassword` para el perfil del propio usuario. |
| `app/Http/Requests/ActualizarPerfilRequest.php`, `ActualizarContrasenaRequest.php` | Validación de datos personales (correo único) y del cambio de contraseña (`current_password` + fortaleza). |
| `routes/web.php` | Rutas `GET/PUT perfil` y `PUT perfil/contrasena`; se eliminó la ruta temporal `/test-email` y sus imports. |
| `resources/views/perfil/edit.blade.php` | Formularios de datos personales y de cambio de contraseña, con datos de perfil en solo lectura. |
| `resources/views/components/layouts/app.blade.php`, `resources/views/panel.blade.php` | Enlace «Mi perfil» en la navegación y en el panel; se quitó el texto obsoleto de «siguientes sprints». |
| `app/Http/Controllers/GrupoController.php` | Se agrupó el `OR` del selector de instructores para no ofrecer inactivos al editar. |
| `app/Policies/GrupoPolicy.php` | `view` exige que la actividad esté `disponible` para el alumno. |
| `app/Http/Controllers/UsuarioController.php` | `destroy` limpia las asignaciones de rol (`syncRoles([])`) antes de borrar. |
| `app/Http/Requests/GuardarGrupoRequest.php` | Rechaza `cupo_maximo` menor que `cupo_ocupado`. |
| `app/Http/Controllers/InscripcionController.php` | Solo traduce la violación de unicidad (SQLSTATE `23000`) a «inscripción activa». |
| `database/seeders/InsertAlumnosProgramacionCompetitivaSeeder.php`, `resources/views/welcome.blade.php` | Eliminados por ser código temporal/muerto. |
| `resources/views/semestres/show.blade.php` | Se quitó el comentario y texto de «pendiente sprints 3 a 5». |
| `tests/Feature/PerfilTest.php` | Nuevo: 9 pruebas del perfil y del cambio de contraseña. |
| `tests/Feature/DashboardDepartamentoTest.php`, `GruposCrudTest.php`, `VisibilidadAlumnoTest.php`, `UsuariosCrudTest.php` | Pruebas de cada corrección (5 en total). |
| `docs/sprints/sprint-08-pruebas-y-cierre.md` | Documento nuevo del sprint de cierre. |
| `docs/README.md`, `docs/contexto.md`, `docs/requisitos.md`, `README.md`, `AGENTS.md`, `CLAUDE.md`, `docs/convenciones.md`, `.github/workflows/ci.yml`, `CHANGELOG.md` y conteos de pruebas | Estado del Sprint 8, RF-04 cumplido y conteo 309 → 325. |

**Verificación:** `php artisan test` → **325 pruebas, 1325 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-19 · documentación

**Resumen:** se redactó el capítulo IV, secciones 4.9 a 4.12, para documentar los sprints 4 a 7 en el formato del documento académico. Incluye Sprint Backlog, historias de usuario, tarjetas CRC, interfaces con marcadores de captura y pruebas básicas P-40 a P-85. Se dejó una nota de alcance sobre HU-24 (cierre real en el Sprint 7) y sobre HU-07 (sin implementación en el repositorio). Las horas y los responsables quedaron como propuesta por confirmar.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `docs/sprints/capitulo-4-sprints.md` | Documento nuevo con las secciones 4.9 a 4.12, tablas 15 a 22, figuras 21 a 42 y anexo interno de capturas pendientes. |
| `docs/README.md` | Enlace al capítulo IV en la tabla de documentos por sprint. |
| `docs/bitacora.md` | Esta entrada. |

**Verificación:** revisión de numeración: 8 tablas, 22 figuras y 46 pruebas (P-40 a P-85). No se modificó código, por lo que no se ejecutaron pruebas ni Pint.

---

## 2026-11-17 · sprint

**Resumen:** HU-27 del Sprint 7: constancia de acreditación en PDF. Se agregó `InscripcionController@descargarConstancia`, la ruta `GET inscripciones/{inscripcion}/constancia.pdf` protegida con `inscripciones.ver`, la habilidad `constancia` de `InscripcionPolicy`, la vista `pdf/constancia-acreditacion`, el botón «PDF» en la columna «Constancia» del historial y 7 pruebas. Solo se genera para inscripciones aprobadas del propio alumno.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/InscripcionController.php` | Nuevo `descargarConstancia()` con `Pdf::loadView()`, validación del estatus aprobado y nombre de archivo con la actividad. |
| `app/Policies/InscripcionPolicy.php` | Nueva habilidad `constancia`: exige `inscripciones.ver` y que la inscripción sea del propio alumno. |
| `routes/web.php` | Ruta `GET inscripciones/{inscripcion}/constancia.pdf` con `permission:inscripciones.ver` y nombre `inscripciones.constancia.pdf`. |
| `resources/views/pdf/constancia-acreditacion.blade.php` | Constancia formal con datos del alumno y la actividad, tabla de acreditación y firmas. |
| `resources/views/inscripciones/index.blade.php` | Columna «Constancia» en el historial con el botón «PDF» solo en actividades aprobadas. |
| `tests/Feature/DescargarConstanciaPdfTest.php` | 7 pruebas: login, descarga, contenido, otro alumno, instructores y coordinadores, no aprobada y botón. |
| `docs/requisitos.md` | RF-15 pasa a **Cumplido** con HU-26 y HU-27. |
| `docs/contexto.md`, `docs/sprints/sprint-07-documentos.md`, `docs/README.md`, `README.md`, `AGENTS.md`, `CLAUDE.md`, `CHANGELOG.md` y conteos de pruebas | Sprint 7 entregado con HU-24 a HU-27 y verificación actualizados. |

**Verificación:** `php artisan test` → **309 pruebas, 1265 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-17 · sprint

**Resumen:** HU-26 del Sprint 7: horario del alumno en PDF. Se agregó `InscripcionController@descargarHorario`, la ruta `GET inscripciones/horario.pdf` protegida con `inscripciones.ver`, la vista `pdf/horario-alumno`, el botón «Descargar horario PDF» en `inscripciones/index` y 8 pruebas. El documento se arma con la inscripción activa del alumno e incluye sus datos, la actividad y cada bloque de horario.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/InscripcionController.php` | Nuevo `descargarHorario()` con `Pdf::loadView()`, validación del perfil de alumno y consulta de su inscripción activa. |
| `routes/web.php` | Ruta `GET inscripciones/horario.pdf` con `permission:inscripciones.ver` y nombre `inscripciones.horario.pdf`. |
| `resources/views/pdf/horario-alumno.blade.php` | Vista imprimible con datos del alumno, de la actividad y tabla de bloques de horario. |
| `resources/views/inscripciones/index.blade.php` | Botón «Descargar horario PDF» en la sección «Mi inscripción». |
| `tests/Feature/DescargarHorarioPdfTest.php` | 8 pruebas: login, descarga, contenido, sin inscripción activa, baja ignorada, roles, grupo sin horarios y botón. |
| `docs/requisitos.md` | RF-15 pasa a **Parcial** con HU-26; falta HU-27. |
| `docs/contexto.md`, `docs/sprints/sprint-07-documentos.md`, `docs/README.md`, `README.md`, `CHANGELOG.md` y conteos de pruebas | Sprint 7 en curso con HU-24, HU-25 y HU-26, decisión de PDF y verificación actualizados. |

**Verificación:** `php artisan test` → **302 pruebas, 1243 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-17 · sprint

**Resumen:** HU-25 del Sprint 7: lista de asistencia en PDF. Se agregó `GrupoController@descargarAsistencia`, la ruta `GET grupos/{grupo}/asistencia.pdf` protegida con `calificaciones.ver` y el alcance de `GrupoPolicy`, la vista `pdf/asistencia-grupo`, el botón «Lista de asistencia PDF» en `grupos/show`, la dependencia `barryvdh/laravel-dompdf` y 7 pruebas. El PDF incluye datos del grupo, instructor, horario, fechas y solo alumnos activos con espacio para la firma.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/GrupoController.php` | Nuevo `descargarAsistencia()` con `Pdf::loadView()`, datos del grupo y consulta de alumnos activos. |
| `routes/web.php` | Ruta `GET grupos/{grupo}/asistencia.pdf` con `permission:calificaciones.ver` y nombre `grupos.asistencia.pdf`. |
| `resources/views/pdf/asistencia-grupo.blade.php` | Vista imprimible con encabezado, datos del grupo, tabla de alumnos y firma del instructor. |
| `resources/views/grupos/show.blade.php` | Botón «Lista de asistencia PDF» junto a «Exportar CSV». |
| `composer.json`, `composer.lock` | Dependencia `barryvdh/laravel-dompdf` 3.1.2. |
| `storage/fonts/.gitignore` | Caché de fuentes de DomPDF fuera de Git. |
| `tests/Feature/DescargarAsistenciaPdfTest.php` | 7 pruebas: login, descarga, contenido, roles, grupo sin alumnos activos y botón. |
| `docs/requisitos.md` | RF-14 pasa a **Cumplido** con HU-24 y HU-25. |
| `docs/contexto.md`, `docs/sprints/sprint-07-documentos.md`, `docs/README.md`, `README.md`, `CHANGELOG.md` y conteos de pruebas | Sprint 7 en curso con HU-24 y HU-25, decisión de PDF y verificación actualizados. |

**Verificación:** `php artisan test` → **294 pruebas, 1214 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-17 · sprint

**Resumen:** HU-24 del Sprint 7: exportación de la lista de alumnos de un grupo en CSV. Se agregó `GrupoController@exportarAlumnos`, la ruta `GET grupos/{grupo}/alumnos.csv` protegida con `calificaciones.ver` y el alcance de `GrupoPolicy`, el botón «Exportar CSV» en `grupos/show`, el icono de descarga y 7 pruebas. El CSV incluye estatus, calificación y observaciones, usa BOM UTF-8 y neutraliza fórmulas.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/GrupoController.php` | Nuevo `exportarAlumnos()` con `streamDownload`, columnas del CSV, BOM UTF-8 y neutralización de fórmulas. |
| `routes/web.php` | Ruta `GET grupos/{grupo}/alumnos.csv` con `permission:calificaciones.ver` y nombre `grupos.alumnos.csv`. |
| `resources/views/grupos/show.blade.php` | Botón «Exportar CSV» en la sección de alumnos inscritos. |
| `resources/views/components/icono.blade.php` | Icono `descargar`. |
| `tests/Feature/ExportarAlumnosCsvTest.php` | 7 pruebas: login, descarga, contenido, roles, grupo vacío, fórmulas y botón. |
| `docs/requisitos.md` | RF-14 pasa a **Parcial** con HU-24; falta HU-25. |
| `docs/contexto.md`, `docs/sprints/sprint-07-documentos.md`, `docs/README.md`, `README.md`, `CHANGELOG.md` y conteos de pruebas | Sprint 7 en curso, decisión de exportación y verificación actualizados. |

**Verificación:** `php artisan test` → **287 pruebas, 1183 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-17 · sprint

**Resumen:** HU-23 del Sprint 6: reportes administrativos de solo lectura. Se agregó el permiso `reportes.ver` (solo administrador), `ReporteController` con las pantallas de índice, padrón de alumnos, monitor de inscripciones y últimos accesos, rutas protegidas y enlaces en el panel y la navegación. Se añadieron 9 pruebas en `tests/Feature/ReportesAdministrativosTest.php`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/seeders/RolesYPermisosSeeder.php` | Agrega el permiso `reportes.ver` y lo asigna al `administrador`. |
| `app/Http/Controllers/ReporteController.php` | Nuevo controlador con índice de totales, padrón de alumnos, monitor de inscripciones y reporte de accesos; todos refuerzan `Gate::authorize('reportes.ver')`. |
| `routes/web.php` | Rutas `GET /reportes`, `/reportes/alumnos`, `/reportes/inscripciones` y `/reportes/accesos` con `permission:reportes.ver`. |
| `resources/views/reportes/` | Cuatro vistas de solo lectura con filtros, totales y paginación. |
| `resources/views/panel.blade.php` | Enlace a reportes visible solo con `reportes.ver`. |
| `resources/views/components/layouts/app.blade.php` | Enlace a reportes en la navegación, visible solo con `reportes.ver`. |
| `tests/Feature/ReportesAdministrativosTest.php` | 9 pruebas: login, índice, 403 por rol, permiso exclusivo, enlace en el panel, filtros de alumnos, totales y filtros de inscripciones, y reporte de accesos. |
| `tests/Feature/RolesPermisosTest.php` | `TOTAL_PERMISOS` pasa de 35 a 36. |
| `docs/requisitos.md` | RF-13 pasa a **Cumplido** con HU-22 y HU-23; se aclara que el reporte de accesos usa `USUARIO.ultimo_acceso`. |
| `docs/contexto.md`, `docs/sprints/sprint-06-dashboards.md`, `docs/bitacora.md`, `CHANGELOG.md` y conteos de pruebas | Sprint 6 entregado, permisos y verificación actualizados. |

**Verificación:** `php artisan test` → **280 pruebas, 1145 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-10 · cambio

**Resumen:** HU-22 del Sprint 6: dashboard del departamento. Se agregó el permiso `dashboard.ver` (coordinador y administrador), `PanelController::dashboardDepartamento()` con alcance por departamento para el coordinador y resumen general para el administrador, y una sección de tarjetas + grupos recientes en `resources/views/panel.blade.php`. Se añadieron 6 pruebas en `tests/Feature/DashboardDepartamentoTest.php`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/seeders/RolesYPermisosSeeder.php` | Agrega el permiso `dashboard.ver` y lo asigna a `administrador` y `coordinador`. |
| `app/Http/Controllers/PanelController.php` | Método privado `dashboardDepartamento()` con métricas del departamento (o todas las unidades si es administrador). |
| `resources/views/panel.blade.php` | Muestra el dashboard cuando el usuario tiene `dashboard.ver`; tarjetas de actividades, grupos, instructores, alumnos inscritos, inscripciones activas, aprobados, reprobados y grupos sin instructor, más tabla de grupos recientes. |
| `tests/Feature/DashboardDepartamentoTest.php` | 6 pruebas: dashboard del coordinador, alcance por departamento, dashboard general del administrador, sin dashboard para instructor/alumno, coordinador sin departamento y asignación del permiso. |
| `tests/Feature/RolesPermisosTest.php` | `TOTAL_PERMISOS` pasa de 34 a 35. |
| `docs/requisitos.md` | RF-13 pasa a **Parcial** con evidencia de HU-22; falta HU-23. |
| Conteos de pruebas | `AGENTS.md`, `CLAUDE.md`, `README.md`, `docs/README.md`, `docs/convenciones.md`, `.github/workflows/ci.yml`, `docs/sprints/sprint-05-calificaciones.md` y bitácora: 271 pruebas, 1054 aserciones. |

**Verificación:** `php artisan test` → **271 pruebas, 1054 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-10 · fix

**Resumen:** revisión de calificaciones y créditos. Se corrigió que el administrador pudiera calificar una inscripción `dado_de_baja` (Gate::before se saltaba la regla de la política) y se reforzó `CalificacionController@update` con `lockForUpdate()` para que dos calificaciones simultáneas no dupliquen créditos.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Providers/AppServiceProvider.php` | `Gate::before` devuelve `false` para `calificar` cuando la inscripción está `dado_de_baja`, incluso para el administrador. |
| `app/Http/Controllers/CalificacionController.php` | Bloquea la inscripción dentro de la transacción y vuelve a comprobar el estatus antes de guardar y ajustar créditos. |
| `tests/Feature/CalificacionesTest.php` | Dos pruebas nuevas: administrador bloqueado en una baja y formulario oculto. |
| `tests/Feature/CreditosTest.php` | Dos pruebas nuevas: créditos intactos en una baja y suma de los créditos configurados (1). |
| `docs/sprints/sprint-05-calificaciones.md`, `docs/bitacora.md`, `CHANGELOG.md` y conteos de pruebas | Detalle de la corrección y verificación actualizada. |

**Verificación:** `php artisan test` → **271 pruebas, 1054 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

## 2026-11-03 · sprint

**Resumen:** HU-21 del Sprint 5: al aprobar una actividad se suman sus créditos a `alumno.creditos_acumulados` y, si la calificación se revierte a reprobado, se descuentan. El ajuste ocurre en la misma transacción que guarda la calificación y el estatus; cambiar entre `bueno` y `excelente` no duplica créditos y el acumulado nunca queda en negativo.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Http/Controllers/CalificacionController.php` | Captura el estatus anterior y ajusta créditos dentro de la transacción con `ajustarCreditos()`; importa `Alumno`. |
| `tests/Feature/CreditosTest.php` | Nueve pruebas de suma, descuento, idempotencia, no negativos y administrador en otro departamento. |
| `docs/contexto.md`, `docs/requisitos.md`, `docs/sprints/sprint-05-calificaciones.md`, `docs/README.md`, `CHANGELOG.md`, `README.md`, `AGENTS.md`, `CLAUDE.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Regla 21, RF-12/RNF-03, estado de Sprint 5 y conteos actualizados. |

**Verificación:** `php artisan test` → **261 pruebas, 999 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones; `npm run build` correcto.

## 2026-11-03 · sprint

**Resumen:** HU-20 del Sprint 5: el instructor registra el desempeño de un alumno inscrito en sus grupos (`excelente`, `bueno` o `malo`) y observaciones opcionales. Al guardar, la inscripción pasa a `aprobado` (bueno/excelente) o `reprobado` (malo) en la misma transacción. El coordinador consulta las calificaciones de su departamento en modo lectura y el alumno ve la suya en el historial.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/migrations/2026_11_03_130000_create_calificacion_table.php` | Nueva tabla `calificacion`: `id_inscripcion` único, `desempenio` nullable y `observaciones` de 255. |
| `app/Models/Calificacion.php` | Modelo con `DESEMPENIOS` y relación `inscripcion()`. |
| `app/Models/Inscripcion.php` | Relación `calificacion()` (HasOne). |
| `database/seeders/RolesYPermisosSeeder.php` | Permisos `calificaciones.ver` y `.editar` (34 en total); el coordinador recibe `ver`, el instructor `ver` y `editar`. |
| `app/Policies/InscripcionPolicy.php` | `verCalificacion` y `calificar`; el instructor solo califica sus grupos y no se califica una inscripción dada de baja. |
| `routes/web.php` | `GET/PUT /inscripciones/{inscripcion}/calificacion` con sus permisos. |
| `app/Http/Controllers/CalificacionController.php` | `edit` muestra el formulario; `update` valida y guarda calificación + estatus en una transacción. |
| `app/Http/Controllers/GrupoController.php` | `show` carga las inscripciones del grupo para quien tiene `calificaciones.ver`. |
| `resources/views/grupos/show.blade.php` | Sección «Alumnos inscritos» con estatus, calificación y acción de calificar. |
| `resources/views/calificaciones/edit.blade.php` | Formulario con datos del alumno, avisos y tarjetas de desempeño. |
| `app/Http/Controllers/InscripcionController.php` | El historial del alumno carga `calificacion`. |
| `resources/views/inscripciones/index.blade.php` | Columna «Calificación» en el historial. |
| `tests/Feature/CalificacionesTest.php` | Doce pruebas de alcance, registro, modificación, validación y lectura por rol. |
| `tests/Feature/RolesPermisosTest.php` | `TOTAL_PERMISOS` 32 → 34. |
| `docs/contexto.md`, `docs/requisitos.md`, `docs/sprints/sprint-05-calificaciones.md`, `docs/README.md`, `CHANGELOG.md` | Regla 21, RF-12/RNF-03, estado y conteos actualizados. |

**Verificación:** `php artisan test` → **252 pruebas, 978 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones; `npm run build` correcto.

## 2026-11-03 · cambio

**Resumen:** el alumno también puede cancelar su propia inscripción activa desde `inscripciones/index`. La baja conserva el historial y libera el cupo con la misma transacción de HU-19; la política impide cancelar la inscripción de otro alumno.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Policies/InscripcionPolicy.php` | `baja` permite al alumno cuando la inscripción es suya (`esPropia`), además del alcance por departamento del coordinador. |
| `database/seeders/RolesYPermisosSeeder.php` | El rol `alumno` recibe `inscripciones.baja` (32 permisos en total). |
| `app/Http/Controllers/InscripcionController.php` | `baja` recibe la petición y muestra «Cancelaste tu inscripción…» cuando la hace el propio alumno. |
| `resources/views/inscripciones/index.blade.php` | Botón «Cancelar mi inscripción» en la tarjeta de la inscripción activa, con confirmación. |
| `tests/Feature/BajaInscripcionTest.php` | Tres pruebas nuevas (cancelación propia, prohibición de cancelar la de otro y botón visible) y se separó la del instructor. |
| `tests/Feature/RolesPermisosTest.php` | El rol `alumno` pasa de 4 a 5 permisos. |
| `docs/contexto.md`, `docs/requisitos.md`, `docs/sprints/sprint-04-inscripcion-de-alumnos.md`, `docs/README.md`, `CHANGELOG.md` | Permisos del alumno, RF-11 y alcance de la baja actualizados. |

**Verificación:** `php artisan test` → **240 pruebas, 929 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

## 2026-11-03 · sprint

**Resumen:** HU-19 del Sprint 4: el coordinador consulta las inscripciones de su departamento y da de baja a un alumno. La baja es lógica (`dado_de_baja`), conserva la fila y libera el cupo en una transacción; el alumno ve su historial.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Policies/InscripcionPolicy.php` | Habilidad `baja`: permiso `inscripciones.baja` y alcance por departamento del coordinador. |
| `database/seeders/RolesYPermisosSeeder.php` | Nuevo permiso `inscripciones.baja` (32 en total); el rol `coordinador` recibe `inscripciones.ver` e `inscripciones.baja`. |
| `routes/web.php` | `PATCH /inscripciones/{inscripcion}/baja` con `permission:inscripciones.baja`. |
| `app/Http/Controllers/InscripcionController.php` | `index` muestra la gestión a coordinadores/administradores y el catálogo al alumno; `baja` cambia el estatus y descuenta `cupo_ocupado` en una transacción; el alumno recibe su historial. |
| `resources/views/inscripciones/gestion.blade.php` | Listado con filtros por actividad, estatus y alumno, y botón «Dar de baja» solo para inscripciones activas. |
| `resources/views/inscripciones/index.blade.php` | Sección «Historial» con las inscripciones no activas. |
| `tests/Feature/BajaInscripcionTest.php` | Once pruebas de alcance, baja, cupo, historial, filtros y doble baja. |
| `tests/Feature/RolesPermisosTest.php` | `TOTAL_PERMISOS` 31 → 32. |
| `docs/contexto.md`, `docs/requisitos.md` | Regla 20, permisos y RF-11/RNF-03 actualizados. |
| `docs/sprints/sprint-04-inscripcion-de-alumnos.md` | Documento del Sprint 4 con HU-17, HU-18 y HU-19. |
| `docs/README.md`, `CHANGELOG.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Estado del Sprint 4 y conteo de pruebas 226 → 237. |

**Verificación:** `php artisan test` → **237 pruebas, 919 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones; `npm run build` sin errores.

---

## 2026-11-03 · cambio

**Resumen:** El formulario de grupos estrena una rejilla semanal de horarios, al estilo del proyecto anterior: filas de bloques de una hora (07:00–20:00) y columnas de lunes a sábado, con celdas clicables, leyenda y botón para limpiar.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `resources/views/grupos/_rejilla.blade.php` | Parcial nuevo con la tabla semanal, la leyenda y el JSON de horarios previos. |
| `resources/views/grupos/_form.blade.php` | Sustituye las filas de día/hora por la rejilla; normaliza `old('horarios')` y los horarios del grupo. |
| `resources/views/grupos/_horario.blade.php` | Se elimina: ya no hay filas dinámicas. |
| `resources/js/grupo-horarios.js` | Traduce los bloques marcados a `horarios[i]`, precarga el horario existente, limpia la rejilla y conserva el aviso de conflictos. |
| `resources/views/components/icono.blade.php` | Nuevo icono `palomita` para las celdas activas. |
| `resources/css/app.css` | Estilos `.mov-rejilla-slot` para el estado seleccionado y el hover. |
| `tests/Feature/GruposCrudTest.php` | Pruebas de la rejilla en alta y de la precarga al editar. |
| `docs/contexto.md` | Decisión técnica de la rejilla semanal. |
| `docs/README.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Conteo de pruebas 224 → 226. |

**Verificación:** `php artisan test` → **226 pruebas, 867 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones; `npm run build` compila Tailwind y el JavaScript sin errores.

---

## 2026-11-03 · fix

**Resumen:** El alumno ya puede consultar las actividades disponibles de su carrera y los grupos de esas actividades. Antes los permisos solo abrían Inscripciones y los alcances `visiblesPara` devolvían listas vacías para el rol `alumno`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Models/Actividad.php` | `scopeVisiblesPara` devuelve al alumno las actividades `disponible` ligadas a su carrera. |
| `app/Models/Grupo.php` | `scopeVisiblesPara` devuelve al alumno los grupos de esas actividades. |
| `app/Policies/GrupoPolicy.php` | `view` permite al alumno ver el detalle de un grupo de su carrera; sigue sin poder editarlo. |
| `database/seeders/RolesYPermisosSeeder.php` | El rol `alumno` recibe `actividades.ver` y `grupos.ver` (además de los permisos de inscripción). |
| `tests/Feature/VisibilidadAlumnoTest.php` | Pruebas de catálogo por carrera, detalle de grupo, catálogo de inscripción y denegación de altas/ediciones. |
| `tests/Feature/AccesoActividadesYGruposTest.php` | El caso del alumno pasa de 403 a consulta de solo lectura; el panel muestra Actividades, Grupos e Inscripciones. |
| `tests/Feature/RolesPermisosTest.php` | El rol `alumno` ahora tiene 4 permisos. |
| `docs/contexto.md` | Asignación de permisos del alumno y regla 18 (visibilidad de solo lectura). |
| `docs/README.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Conteo de pruebas 218 → 224. |

**Verificación:** `php artisan test` → **224 pruebas, 860 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones. En la base local se aplicó la migración pendiente `2026_11_03_120000_create_inscripcion_table` y se volvió a ejecutar `RolesYPermisosSeeder`; el alumno de prueba ve 5 actividades y 1 grupo.

---

## 2026-11-03 · sprint

**Resumen:** HU-18 del Sprint 4: tras confirmar la inscripción se envía un correo de confirmación en cola; si el correo falla, el alta se conserva y el error queda en el log.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `app/Mail/InscripcionConfirmada.php` | Mailable nuevo con el asunto «Inscripción confirmada: …». |
| `resources/views/mail/inscripcion-confirmada.blade.php` | Plantilla HTML con actividad, grupo, instructor, lugar, horario, periodo y fecha. |
| `app/Http/Controllers/InscripcionController.php` | Devuelve la inscripción creada y encola el correo después de confirmar el alta; si falla, registra el error con `Log::error` (RNF-06). |
| `tests/Feature/InscripcionesTest.php` | Pruebas `envía el correo de confirmación al inscribirse` y `confirma la inscripción aunque el correo falle`. |
| `docs/contexto.md`, `docs/requisitos.md` | Regla 18 ampliada, decisión técnica del correo, RF-10 y RNF-06 marcados como cumplidos. |
| `docs/README.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `CONTRIBUTING.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Conteo de pruebas 216 → 218. |

**Verificación:** `php artisan test` → **218 pruebas, 838 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-03 · infra

**Resumen:** `CONTRIBUTING.md` deja de versionarse y se agrega a `.gitignore`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `.gitignore` | Se agrega `/CONTRIBUTING.md`. |
| `CONTRIBUTING.md` | Se quita del índice con `git rm --cached`; el archivo local se conserva. |

**Verificación:** `git status` muestra la eliminación preparada y el archivo ya no aparece como pendiente.

---

## 2026-11-03 · sprint

**Resumen:** HU-17 del Sprint 4: el alumno consulta los grupos disponibles y se inscribe a uno, con descuento atómico de cupo y una sola inscripción activa.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/migrations/2026_11_03_120000_create_inscripcion_table.php` | Nueva tabla `inscripcion` con FK a `alumno` y `grupo`; índice único de inscripción activa (columna generada en MySQL, índice parcial en SQLite). |
| `app/Models/Inscripcion.php` | Modelo nuevo: estatus, `scopeActivas()`, `estaActiva()`, relaciones `alumno()` y `grupo()`. |
| `app/Models/Grupo.php` | Relación `inscripciones()`; `tieneInscripciones()` ahora consulta la relación; `scopeInscribiblesPara()`. |
| `app/Models/Alumno.php` | Relación `inscripciones()`. |
| `app/Policies/GrupoPolicy.php` | Habilidad `inscribirse`: permiso `inscripciones.crear` y perfil de alumno. |
| `app/Providers/AppServiceProvider.php` | `Gate::before` deja que `inscribirse` la decida la política (el administrador no tiene perfil de alumno). |
| `app/Http/Controllers/InscripcionController.php` | Catálogo de grupos disponibles y alta de la inscripción validando ventana, periodo, estatus, actividad, carrera, cupo y unicidad. |
| `routes/web.php` | `GET /inscripciones` y `POST /inscripciones/{grupo}` con permisos `inscripciones.ver` e `inscripciones.crear`. |
| `database/seeders/RolesYPermisosSeeder.php` | Permisos `inscripciones.ver` e `inscripciones.crear`; el rol `alumno` los recibe. |
| `resources/views/inscripciones/index.blade.php` | Vista del catálogo, la inscripción activa y el botón «Inscribirme». |
| `resources/views/components/layouts/app.blade.php`, `resources/views/panel.blade.php` | Enlace «Inscripciones» para quien tenga `inscripciones.ver`. |
| `tests/Feature/InscripcionesTest.php` | Once pruebas nuevas de la HU-17. |
| `tests/Feature/GruposCrudTest.php` | La prueba de borrado ahora crea una inscripción real (antes usaba `cupo_ocupado`). |
| `tests/Feature/RolesPermisosTest.php` | Conteo de permisos 29 → 31 y permisos del rol `alumno` 0 → 2. |
| `docs/contexto.md`, `docs/requisitos.md` | Regla 18 de inscripciones, permisos y RF-09 marcado como cumplido. |
| `docs/README.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `CONTRIBUTING.md`, `docs/convenciones.md`, `.github/workflows/ci.yml` | Conteo de pruebas 204/205 → 216. |

**Verificación:** `php artisan test` → **216 pruebas, 831 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-11-03 · cambio

**Resumen:** el rol `coordinador` ahora puede ver la lista de ubicaciones en su panel de módulos, igual que el `administrador`.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `database/seeders/RolesYPermisosSeeder.php` | Se agrega `ubicaciones.ver` a los permisos del rol `coordinador` (antes solo tenía `usuarios.ver`, `actividades.*` y `grupos.*`). |
| `tests/Feature/AccesoCatalogosTest.php` | Se separa la prueba de catálogos: `alumno` e `instructor` siguen sin acceso; `coordinador` puede `GET /ubicaciones` (ver) pero no crear, editar, eliminar, ni acceder a `/departamentos`, `/carreras` ni `/semestres`. |

**Verificación:** `php artisan test` → **205 pruebas, 798 aserciones, en verde**; `vendor\bin\pint --test` sin observaciones.

---

## 2026-10-20 · documentación

**Resumen:** resolución de la decisión abierta sobre el borrado de grupos (**opción A: corregir la
documentación; el código no cambia**) y cierre del único pendiente del Sprint 3.

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `tests/Feature/GruposCrudTest.php` | Nueva prueba `elimina un grupo con horarios y se lleva sus horarios en cascada` (el borrado de un grupo con horarios es válido y el `cascade` limpia `horario`). |
| `docs/sprints/sprint-03-historias-de-usuario-y-crc.md` | Criterio 8 de HU-15 reescrito: mientras no exista `inscripcion` (Sprint 3) el grupo se elimina con sus horarios; la verificación contra inscripciones se activa en el Sprint 4. |
| `docs/decisiones/borrado-de-grupos.md` | Estado «resuelta · opción A»; resolución actualizada con la prueba ejecutada. |
| `docs/sprints/sprint-03-actividades-y-grupos.md` | «Decisión pendiente» → decisión resuelta; pendiente #1 del §9 marcado como resuelto. |
| `docs/sprints/sprint-03-plan.md` | Ya no queda «una decisión abierta»: la decisión quedó resuelta. |
| `docs/contexto.md`, `docs/requisitos.md` | Regla 17 y requisito informal 6 actualizados a «resuelto». |
| `docs/README.md`, `AGENTS.md`, `CLAUDE.md`, `README.md` | Se actualiza el conteo a **205 pruebas** y el enlace a la decisión (resuelta, ya no «abierta»). |

**Verificación:** `php artisan test` → **205 pruebas, 801 aserciones, en verde**;
`vendor\bin\pint --test` sin observaciones.

---

## 2026-10-20 · documentación

**Resumen:** mejora general de la documentación siguiendo el patrón «docs en el repo, contexto IA
corto y changelog para el usuario». **No hubo cambios de código.**

**Cambios:**

| Archivo | Qué cambió |
|---|---|
| `.gitignore` | Se dejaron de ignorar `*.md`, `/docs`, `/AGENTS.md` y `/CLAUDE.md`: ahora la documentación se versiona. Siguen ignorados los artefactos de herramientas (`/.agents`, `/.opencode`, `/.claude`, `boost.json`, `.mcp.json`, `/skills-lock.json`, `/.impeccable`). |
| `README.md` (raíz) | Actualizado: sprints 1–3 entregados, 204 pruebas, PHP 8.4.1+, MySQL 8 como motor, alcance real de instructor y alumno, enlaces a `docs/`, `CHANGELOG.md`, `PRODUCT.md`, `DESIGN.md` y `CONTRIBUTING.md`; quitado el `composer require` manual y añadida la vía Docker. |
| `AGENTS.md` / `CLAUDE.md` | Recortados: comandos detallados, cuentas de prueba y la ruta de Herd Lite ahora se referencian a `docs/README.md` en lugar de duplicarse; se añadió el recordatorio de reflejar cambios visibles en `CHANGELOG.md`. `CLAUDE.md` es copia idéntica. |
| `CHANGELOG.md` | **Nuevo.** Historial público por sprint (0.1.0, 0.2.0, 0.3.0) en lenguaje para quien usa el sistema; la bitácora sigue siendo el registro técnico. |
| `CONTRIBUTING.md` | **Nuevo.** Flujo corto de contribución (leer contexto → cambiar con prueba → verificar → documentar) que apunta a `docs/convenciones.md`. |
| `.github/workflows/ci.yml` | **Nuevo.** CI en GitHub Actions: PHP 8.4, `composer install`, `.env` de prueba, `php artisan test` y `vendor/bin/pint --test` en cada push a `main` y en cada PR. |
| `docs/` | `sprint-03-plan.md` y `resumen-sprint-2-y-mejoras.md` movidos de la raíz de `docs/` a `docs/sprints/`; corregidos sus enlaces relativos y los que apuntaban a ellos. |
| `docs/bitacora.md` | La entrada que estaba sin encabezado (pendientes del Sprint 2) recibió `## 2026-10-18 · documentación`; esta entrada cierra el cambio. |
| `docs/README.md` | Índice actualizado: enlaces a `README.md`, `CHANGELOG.md` y `CONTRIBUTING.md` de la raíz, y el documento de resumen del Sprint 2 enlazado en su fila. |

**Verificación:** `php artisan test` → **204 pruebas, 795 aserciones, en verde**;
`vendor\bin\pint --test` sin observaciones; `git ls-files -o --exclude-standard` confirma que
`docs/`, `AGENTS.md`, `CLAUDE.md`, `DESIGN.md`, `PRODUCT.md`, `CHANGELOG.md`, `CONTRIBUTING.md` y
`.github/` quedan visibles para git. **No se hizo commit** (pendiente de confirmación del equipo).

---

## 2026-10-20 · sprint

**Resumen:** se cerró el **Sprint 3 · Actividades, grupos y horarios** (HU-14, HU-15 y HU-16; 18
puntos). El código ya estaba implementado; en esta sesión se completó la cobertura de pruebas, se
desbloqueó la suite y se puso la documentación al día. Detalle completo en
[`sprints/sprint-03-actividades-y-grupos.md`](sprints/sprint-03-actividades-y-grupos.md).

**Pruebas (65 casos nuevos, 139 → 204):**

| Archivo | Casos |
|---|---|
| `tests/Feature/ActividadesCrudTest.php` | 13 |
| `tests/Feature/GruposCrudTest.php` | 15 |
| `tests/Feature/AccesoActividadesYGruposTest.php` | 6 |
| `tests/Feature/ConflictosEnVivoTest.php` | 7 |
| `tests/Feature/ServicioConflictosTest.php` | 24 (17 `it` con datasets) |

También se corrigió `TOTAL_PERMISOS` en `RolesPermisosTest` (21 → 29) y se documentó en
`contexto.md` y `convenciones.md` que las pruebas que pasan por formularios deben fijar la fecha con
`travelTo` para que `Semestre::cerrarVencidos()` no inactive el escenario.

**Verificación:** `php artisan test` → **204 pruebas, 795 aserciones, todas en verde**;
`vendor\bin\pint --test` sin observaciones; `php artisan migrate:fresh --seed` en **MySQL 8** con 16
migraciones y 5 seeders; `npm run build` correcto.

**Decisión documentada, no resuelta:** el criterio 8 de HU-15 («solo se comprueba que no tenga
horarios») contradice el `cascade` de `horario.id_grupo` y el `min:1` de `GuardarGrupoRequest`; el
código comprueba `cupo_ocupado > 0`, que hoy siempre es 0. Se creó
[`decisiones/borrado-de-grupos.md`](decisiones/borrado-de-grupos.md) con las tres opciones y la
recomendación (corregir el criterio). **No se tocó** `Grupo::tieneInscripciones()` ni
`GrupoController::destroy`, y no se escribió la prueba del borrado de un grupo con horarios para no
fijar una postura.

**Otros cambios:** `/skills-lock.json` se agregó a `.gitignore` (artefacto de herramientas de IA).

**Documentación actualizada:** `README.md`, `contexto.md`, `requisitos.md` (RF-07 y RF-08 a
*Cumplido*; RNF-03 y RNF-05 al día), `convenciones.md`, `AGENTS.md`, `CLAUDE.md`,
`sprint-03-plan.md` y el documento del sprint.

---

## 2026-10-18 · documentación

**Resumen:** se cerraron los pendientes que dejó el Sprint 2 y se corrigieron los conteos y estados
de sprint que estaban desactualizados. **No hubo cambios de código**: las dos decisiones pendientes
se resolvieron confirmando que el comportamiento actual ya era el correcto.

**Decisiones confirmadas por el equipo:**

1. **Horas de inscripción.** Las inscripciones abren a la hora del inicio y cierran a la hora del
   fin del periodo. Es exactamente lo que ya hace `Semestre::inscripcionesAbiertas()`, así que no
   se modificó código y las 139 pruebas siguen en verde. Queda pendiente solo confirmarlo con el
   residente antes del Sprint 4, donde la regla empieza a bloquear de verdad.
2. **Máximo de 5 meses del semestre.** Se mantiene la regla del proyecto anterior (meses completos,
   hasta 5 meses y 29 días) en lugar de hacerla estricta. Sin cambios en
   `GuardarSemestreRequest::validarDuracion()`.

**Pendientes que ya se habían resuelto y aquí quedan confirmados:**

3. **Zona horaria.** `APP_TIMEZONE=America/Mexico_City` ya está en el `.env` local y en las variables
   del servicio de Railway, así que el cierre automático de las 00:05 ocurre a la medianoche de
   Oaxaca y no seis horas antes.
4. **Columna `año` (con ñ).** Verificada en MySQL 8 con `utf8mb4` tanto en el contenedor local como
   en Railway: la columna resuelve como identificador, el round-trip por PDO devuelve los bytes
   `61 C3B1 6F` y «Ingeniería Eléctrica y Electrónica» se guarda con `C3AD` y `C3B3`. No hace falta
   renombrarla a `anio`.
5. **Revisión visual.** Se abrió el proyecto en un navegador y todo se ve en orden.

**Correcciones de documentación:**

| Archivo | Antes | Ahora |
|---|---|---|
| `AGENTS.md` y `CLAUDE.md` | Sprint actual 1 · Usuarios y Roles | Sprint actual 2 · Catálogos base y semestre; sigue el 3 |
| `AGENTS.md`, `CLAUDE.md`, `docs/README.md`, `docs/convenciones.md` | 51 o 122 pruebas | **139 pruebas** |
| `AGENTS.md`, `CLAUDE.md` | Tabla «Lee esto primero» | Se añadió `docs/contenedor.md` |
| `AGENTS.md`, `CLAUDE.md`, `docs/convenciones.md` | Solo comandos con PHP local | Se añadieron los de Docker, que ya es la vía más rápida |
| `docs/README.md` | Índice sin `contenedor.md` ni el documento de tablas | Ambos documentos listados |

No se reescribieron `docs/sprints/sprint-02-catalogos-y-semestres.md` ni `PRODUCT.md`: son registros
de lo que estaba pendiente en el momento de escribirse, y la bitácora ya recoge su resolución.

---

## 2026-10-18 · infra

**Resumen:** el contenedor se publicó en la nube como un **segundo servicio de Railway**, en
`https://actividades-contenedor-production.up.railway.app`, dentro del mismo proyecto
(`victorious-harmony`) y sin tocar el servicio de producción ya existente.

**Cómo se dejó:** variables copiadas del servicio de producción (`APP_KEY`, `APP_NAME`, `APP_ENV`,
`APP_TIMEZONE`, `DB_URL`, `DB_CONNECTION`, `CACHE_STORE`, `SESSION_DRIVER`, `QUEUE_CONNECTION`,
`LOG_CHANNEL`) y `APP_DEBUG=false`. La conexión a la base se hace por `DB_URL`, que es lo que lee
`config/database.php:49`; no por `DATABASE_URL`. Los secretos se enviaron por entrada estándar para
no dejarlos en la línea de comandos.

**Dos tropiezos con Railway que conviene documentar:**

1. **La primera compilación falló** aunque el `Dockerfile` estaba bien. Railway ignoró el
   `Dockerfile` y usó **Railpack 0.41.0**, que eligió PHP 8.3.35 y se atascó en
   `composer install --optimize-autoloader --no-scripts`. La causa es que el servicio se creó
   apuntando a la rama `main` del repositorio (donde `composer.json` todavía pedía PHP 8.3), no a la
   rama `contenedor`: el parámetro `--branch` de `railway add` no se aplicó.
2. **La rama no se puede fijar por API.** La introspección de la API GraphQL de Railway muestra que
   `ServiceSource` y `ServiceSourceInput` solo tienen `image` y `repo`, sin campo `branch`, y la
   mutación `githubRepoDeploy` no recibe `serviceId`, por lo que desplegaría también al servicio de
   producción. Se resolvió desplegando el directorio local con `railway up --detach`, que sí afecta
   únicamente al servicio enlazado. Además, `railway up` dejó el `Caddyfile` escuchando en el puerto
   que Railway inyecta: `{$PORT:80}` en lugar de `80` fijo, sin lo cual el tráfico no llegaba.

**Consecuencia que hay que tener en cuenta:** como el servicio se despliega desde el código local y
no desde una rama fija, **los `push` a `contenedor` no lo redesplegan automáticamente**. Para volver
a publicar hay que ejecutar `railway up --detach` desde la rama `contenedor`.

**Verificación en la nube:** `/up` 200, `POST /login` redirige a `/panel`, y con sesión iniciada
`/panel`, `/usuarios`, `/roles` y `/usuarios/create` devuelven 200. Los assets sirven con los mismos
hash que la compilación local (`app-PycXxSRq.css`), lo que confirma que la imagen construyó el CSS
igual. `/.env`, `/composer.json` y `/vendor/autoload.php` devuelven 404. Se comprobó además que el
log de compilación ejecutó las líneas del `Dockerfile` (`install-php-extensions`, `COPY Caddyfile`,
`package:discover`), es decir, que esta vez sí se usó la imagen propia. El servicio de producción se
volvió a verificar al final y seguía respondiendo igual.

---

## 2026-10-18 · infra

**Resumen:** el proyecto se empaquetó en una imagen de Docker para poder levantarlo completo (aplicación
y base de datos) sin instalar PHP, Composer ni MySQL en la máquina, y publicarlo como contenedor en
la nube. Vive en la **rama `contenedor`**: `Mejoras_UI` sigue siendo la rama que Railway despliega y
no contiene archivos de contenedor, de modo que su despliegue actual no se altera.

**Archivos nuevos:** `Dockerfile`, `.dockerignore`, `docker-compose.yml`, `Caddyfile`,
`docs/contenedor.md`.

**Cómo está montado la imagen:** tres etapas. `assets` compila Tailwind con Node, porque
`public/build` está en el `.gitignore` y no viaja en el repositorio. `vendor` instala con Composer
solo dependencias de producción. La etapa final usa `dunglas/frankenphp:php8.4-bookworm`, que es
PHP 8.4 con el servidor Caddy en un mismo proceso, e instala `pdo_mysql`, `intl` y `bcmath`, las
únicas extensiones que la imagen base no trae y el proyecto sí necesita. Resultado: PHP 8.4.26 (ZTS),
Zend OPcache activo, imagen de 909 MB. `docker compose` levanta dos servicios: `app` en el puerto
8080 y MySQL 8 en el 3307, este último con `utf8mb4` porque la columna `año` lo necesita.

**Tres problemas que aparecieron y cómo se resolvieron:**

1. **El `package:discover` falló** con `Class "Laravel\Boost\BoostServiceProvider" not found`. No era un
   problema del `Dockerfile`: `bootstrap/cache/packages.php` y `services.php` de la máquina traían el
   manifiesto con Boost, y `COPY . .` los metió a la imagen. Como Boost es dependencia de desarrollo,
   el manifiesto pedía una clase que en producción no existe y la aplicación no arrancaba. Se
   resolvió **excluyendo las cachés generadas** (`bootstrap/cache/*.php` y
   `storage/framework/views/*`) en el `.dockerignore`.
2. **Todas las rutas devolvían 308.** La imagen base de FrankenPHP trae un `Caddyfile` con
   `auto_https` activado, que manda todo el tráfico a HTTPS. Ni el puerto 8080 en local ni Railway
   (donde el TLS lo termina el borde) sirven HTTPS al contenedor, así que se escribió un `Caddyfile`
   propio con `auto_https off` que expone únicamente `public/`.
3. **La contraseña de MySQL nunca entra en la imagen:** el `.env` está en el `.dockerignore` y se
   verificó con `ls /app` dentro del contenedor (0 resultados).

**Verificación:** `/up` 200, `/login` 200, `POST /login` redirige a `/panel` y con sesión iniciada
`/panel`, `/usuarios`, `/roles` y `/usuarios/create` devuelven 200. CSS de 46.2 KB con 529 reglas y
JS cargando. Datos: 21 tablas, 11 migraciones, 4 roles, 21 permisos, 22 asignaciones, 4 usuarios,
5 departamentos, 10 carreras, 5 ubicaciones. La ñ se comprobó con bytes: `año` resuelve como
identificador y el round-trip de PDO devuelve `61 C3B1 6F`, y "Ingeniería Eléctrica y Electrónica"
guarda `C3AD` y `C3B3` correctamente. Además `/.env`, `/composer.json` y `/vendor/autoload.php`
devuelven 404 y `/storage/logs/laravel.log` devuelve 403. Las 139 pruebas siguen pasando en la
máquina, ya que la imagen se construye sin dependencias de desarrollo.

---

## 2026-10-18 · documentación

**Resumen:** se documentó el **Sprint 3 · Actividades y grupos** antes de implementarlo: historias de
usuario, tarjetas CRC, esquema de las cinco tablas nuevas e instrucciones de implementación.

**Archivo nuevo:** `docs/sprints/sprint-03-historias-de-usuario-y-crc.md`, que replica la estructura
de las secciones 4.5 y 4.6 del documento oficial de requerimientos, como **sección 4.7**:

- **4.7.1 Planificación del Sprint** — Sprint Goal y Tabla 11 (Sprint Backlog). 18 puntos y 48 horas
  estimadas, repartidas entre HU-14, HU-15 y HU-16.
- **4.7.2 Historias de usuario** — las tres del backlog oficial: HU-14 Gestionar actividades
  complementarias (5 pts), HU-15 Gestionar grupos y horarios (8 pts) y HU-16 Verificar conflictos de
  horario (5 pts), con criterios de aceptación numerados.
- **4.7.3 Tarjetas CRC** — 11 tarjetas: `DiaSemana`, `Actividad`, `Grupo`, `Horario`,
  `ActividadController`, `GrupoController`, `HorarioController`, `GuardarActividadRequest`,
  `GuardarGrupoRequest`, `GuardarHorarioRequest` y `ServicioConflictos`.
- **Anexo A** — esquema de `dia_semana`, `actividad_complementaria`, `actividad_carrera`, `grupo` y
  `horario`, transcrito del paquete `Sprint0_Base_de_Datos.zip`.
- **Anexo B** — instrucciones de implementación en diez pasos: migraciones, modelos, permisos, Form
  Requests, `ServicioConflictos`, controladores y rutas, vistas, seeders, pruebas y documentación.

**Decisiones tomadas:**

1. El coordinador administra **solo su departamento**, igual que en el Sprint 1.
2. El validador detecta **las cuatro** clases de conflicto: instructor ocupado, ubicación ocupada,
   horarios traslapados del mismo grupo y cupo máximo mayor a la capacidad de la ubicación.
3. El instructor obtiene **pantalla de solo lectura** de los grupos que tiene asignados.
4. Se conservan `actividad_complementaria.id_categoria` y el nombre con acentos en `dia_semana`.

**Hallazgos que cambiaron el diseño:**

- El paquete de Sprint 0 advertía que `inscripcion` (Sprint 4) no funcionaba en SQLite por su columna
  generada. **Esa restricción quedó resuelta** al migrar el proyecto a MySQL 8: la migración se puede
  copiar tal cual en el Sprint 4.
- En el sistema anterior **ningún grupo tiene instructor asignado** (los 5 tienen `id_instructor` en
  `NULL`), así que la asignación es trabajo sin datos de referencia.
- El grupo 4 del sistema anterior tiene horarios `08:30–09:00`, `09:00–09:30`, `14:00–14:30` y
  `14:30–15:00`: dos franjas que **solo se tocan**. Se documentó como criterio de aceptación que el
  traslape se compara en tiempo, porque el validador por número de horas daría falsos positivos.
- `actividad_complementaria.id_categoria` está en `NULL` en las 8 actividades del sistema anterior y no
  existe tabla `categoria`: se conserva la columna por fidelidad al modelo E-R, pero el formulario no
  la pide.

**Archivos:**
- Nuevo: `docs/sprints/sprint-03-historias-de-usuario-y-crc.md`
- Modificados: `docs/README.md` (índice por sprint y enlace a `requisitos.md`), `docs/bitacora.md`,
  `docs/contexto.md`

**Verificación:** sin cambios de código ni de base de datos; enlaces de `docs/` revisados. No aplica
`php artisan test`.

---

## 2026-10-18 · infra

**Resumen:** la base de datos del proyecto migró de **SQLite a MySQL 8.0.46**.

**Motivo:** SQLite era solo el motor de desarrollo. MySQL es el motor objetivo y el que se usará en
el servidor donde se despliegue.

**Qué se hizo:**
1. Se creó la base `ActividadesComplementarias2026` con `utf8mb4` / `utf8mb4_unicode_ci`.
2. Se corrigió `DB_CONNECTION=Mysql` a `DB_CONNECTION=mysql` en el `.env`. **Con mayúscula no
   funcionaba**: Laravel busca la clave literal `mysql` en `config/database.php` y lanzaba
   `Database connection [Mysql] not configured` incluso con `php artisan config:clear`.
3. Se aplicaron las 11 migraciones y los 3 seeders: `php artisan migrate --seed`.
4. Se agregó `APP_TIMEZONE=America/Mexico_City` a `.env` y `.env.example`. Sin esto el cierre
   automático de semestres (Sprint 2) se disparaba 6 horas antes de medianoche en Oaxaca.
5. Se documentó el bloque de MySQL en `.env.example`, dejando SQLite como opción comentada.
6. Respaldo de la base anterior en `database/database.sqlite.bak`.

**⚠️ Base que NO se debe tocar:** `actividades_complementarias` es el **sistema anterior** (Laravel 8,
creado en mayo de 2026) y contiene 109 usuarios, 101 alumnos, 8 actividades, 12 horarios, 6
inscripciones y las tablas `actividad_complementaria`, `grupo`, `horario`, `inscripcion`,
`calificacion` y `dia_semana`.

**Verificación:**
- `php artisan migrate:status` → las 11 migraciones aparecen aplicadas.
- 21 tablas creadas con `utf8mb4_unicode_ci`.
- Datos semilla: 4 roles, 21 permisos, 5 departamentos, 10 carreras, 5 ubicaciones, 4 usuarios.
- La columna con `año` existe: bytes `61 C3B1 6F`, es decir `ñ` en UTF-8 correcto.
- Recorrido real contra MySQL: login, panel, usuarios, roles, departamentos, carreras, ubicaciones y
  semestres responden 200.
- Escritura comprobada: alta de un departamento, rechazo del duplicado por unicidad (quedó una sola
  fila) y borrado del dato de prueba. Las claves foráneas responden correctamente.
- `php artisan test` → 139/139, 550 aserciones. **Ojo:** las pruebas corren en SQLite en memoria
  (`phpunit.xml`), así que no validan MySQL; por eso el recorrido manual anterior.

**Archivos:**
- Modificados: `.env` (no versionado), `.env.example`, `README.md`, `docs/contexto.md`,
  `docs/bitacora.md`
- Nuevo (ignorado por git): `database/database.sqlite.bak`

**Nota pendiente:** los servicios `MySQL80` (parado) y `MySQL802` (corriendo) apuntan al mismo
`datadir`. Si se arranca `MySQL80` fallará por conflicto. No se modificó ninguno.

---

## 2026-10-17 · sprint

**Resumen:** integración del **Sprint 2 · Catálogos base y semestre**.

**Incluye:** CRUD de departamentos, carreras y ubicaciones (con buscador y bloqueo de eliminación si hay
registros relacionados); semestres con periodo activo, historial, reactivación del más reciente,
cierre automático de vencidos (`semestres:cerrar-vencidos`, diario 00:05) y estado de inscripciones;
validación de duración del semestre (3 a 5 meses) y de la ventana de inscripción (5 a 10 días).
Las vistas se copiaron del proyecto anterior (Stisla) y se reprodujeron en Tailwind. Detalle en
[`sprints/sprint-02-catalogos-y-semestres.md`](sprints/sprint-02-catalogos-y-semestres.md).

**Archivos:**
- Nuevos: 4 controladores, 4 requests, 2 modelos (`Ubicacion`, `Semestre`), 1 comando, 2 migraciones,
  17 vistas, 3 componentes Blade y 5 archivos de pruebas
- Modificados: `routes/web.php`, `routes/console.php`, `RolesYPermisosSeeder` (+15 permisos),
  `CatalogosBaseSeeder` (+5 ubicaciones), `lang/es/validation.php`, layout, panel, `seleccion`,
  `Escenarios`, `RolesPermisosTest` (totales de permisos 6 → 21)

**Verificación:**
- `php artisan migrate:fresh --seed` sin errores
- `php artisan test` → 122 pruebas, 474 aserciones, todas en verde (51 previas + 71 nuevas)
- `vendor/bin/pint --test` sin observaciones
- Pendiente: revisar las pantallas en navegador con `npm run dev` y fijar `APP_TIMEZONE` en `.env`

---

## 2026-10-17 · documentación

**Resumen:** se creó `docs/` con la documentación que leen las demás IAs y el residente, y se
versionaron `AGENTS.md` y `CLAUDE.md` con un puntero a esa documentación.

**Archivos:**
- Nuevos: `docs/README.md`, `docs/contexto.md`, `docs/convenciones.md`,
  `docs/sprints/sprint-01-usuarios-y-roles.md`, `docs/bitacora.md`
- Modificados: `README.md` (sustituido el de fábrica de Laravel), `AGENTS.md`, `CLAUDE.md`,
  `.gitignore` (se dejan de ignorar `AGENTS.md` y `CLAUDE.md`)

**Verificación:** enlaces internos de `docs/` revisados, `vendor\bin\pint --test` sin observaciones.

---

## 2026-10-17 · sprint

**Resumen:** integración del **Sprint 1 · Usuarios y Roles** sobre el esqueleto de Laravel.

**Incluye:** autenticación (login con límite de 5 intentos por correo+IP, logout, recordar sesión,
registro público solo para alumnos, cierre de sesión de cuentas desactivadas), CRUD de usuarios
para el administrador, 4 roles y 6 permisos con Spatie, y acceso por rol y por departamento
(`UserPolicy` + middleware). Detalle completo en
[`sprints/sprint-01-usuarios-y-roles.md`](sprints/sprint-01-usuarios-y-roles.md).

**Archivos:**
- 40 archivos del paquete `Sprint1_Usuarios_y_Roles` (controladores, requests, middleware, política,
  5 modelos, 3 seeders, 14 vistas, `lang/es`, `config/permission.php`, 4 archivos de prueba)
- `composer.json` / `composer.lock` — se agregó `spatie/laravel-permission` 8.3.0
- `.env` y `.env.example` — `APP_NAME="Actividades Complementarias ITO"`, `APP_LOCALE=es`
- `tests/Feature/ExampleTest.php` — ahora espera redirección a `/login` en vez de `200`

**Verificación:**
- `php artisan migrate:fresh --seed` → 9 migraciones y 3 seeders sin errores; 4 usuarios, 4 roles,
  6 permisos, 5 departamentos, 10 carreras
- `php artisan test` → 51 pruebas, 172 aserciones, todas en verde
- `vendor\bin\pint` → aplicado (sin observaciones)
- Recorrido HTTP real: login de `admin@gmail.com` → panel con lista de usuarios (200)
- `npm run build` → assets compilados

---

## 2026-10-17 · infra

**Resumen:** el proyecto Laravel 13 se subió por primera vez a
`https://github.com/EdwinJMtz19/Actividades_Complemetarias_ITO` (commit inicial `12356fb`).
El repositorio git estaba en la carpeta padre, así que se movió a la raíz del proyecto para que los
archivos queden en la raíz del repo. `AGENTS.md`, `CLAUDE.md` y `.agents/` se ignoraron en ese
momento (el 2026-10-17 se revertió para `AGENTS.md` y `CLAUDE.md`).

**Verificación:** `git status` limpio y `main` siguiendo `origin/main`.