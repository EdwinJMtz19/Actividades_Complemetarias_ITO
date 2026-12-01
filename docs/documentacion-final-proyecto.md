# Documentación Final del Proyecto: Actividades Complementarias ITO

> Sistema web para la administración de actividades complementarias del Instituto Tecnológico de Oaxaca (ITO).
> Stack: **Laravel 13 + Blade + Tailwind 4 + MySQL 8** (SQLite en pruebas).
> Sprint final: **8 · Pruebas y cierre del proyecto** — 2026-11-25.

---

## 1. Resultados

### 1.1 Entregables por sprint

| Sprint | Alcance principal | Historias de usuario | Estado | Pruebas nuevas |
|---|---|---|---|---|
| 1 | Usuarios, roles y permisos (Spatie), autenticación, control de acceso por departamento | HU-01 a HU-06 | ✅ Entregado | 22 |
| 2 | Catálogos base (departamentos, carreras, ubicaciones) y semestres con cierre automático | HU-08 a HU-13 | ✅ Entregado | 19 |
| 3 | Actividades, grupos y horarios; detección de conflictos en vivo | HU-14 a HU-16 | ✅ Entregado | 18 |
| 4 | Inscripción de alumnos, cupo único, correo de confirmación, baja lógica | HU-17 a HU-19 | ✅ Entregado | 13 |
| 5 | Calificaciones cualitativas, actualización de estatus y créditos acumulados | HU-20, HU-21 | ✅ Entregado | 12 |
| 6 | Dashboards por rol (coordinador, admin, instructor) y reportes administrativos | HU-22, HU-23 | ✅ Entregado | 15 |
| 7 | Generación de documentos: CSV de alumnos, PDF de asistencia, horario y constancia | HU-24 a HU-27 | ✅ Entregado | 29 |
| 8 | **Pruebas, corrección de defectos, limpieza y perfil propio (RF-04/HU-07)** | HU-07 | ✅ Entregado | **14** |
| **Total** | **Sistema completo** | **27 HU (26 implementadas)** | | **331 pruebas** |

> **Nota:** HU-24 se documenta en el Sprint 7 (cierre real) aunque el backlog original la ubicaba en el Sprint 6. HU-07 (RF-04) fue el único requisito funcional pendiente y se cerró en el Sprint 8.

### 1.2 Métricas de calidad finales

| Métrica | Valor |
|---|---|
| **Pruebas totales (Pest + PHPUnit)** | **331** |
| **Aserciones** | **1,722** |
| **Cobertura funcional (RF)** | 15/15 **Cumplidos** |
| **Cobertura no funcional (RNF)** | 6/6 **Cumplidos** |
| **Estilo de código (Laravel Pint)** | ✅ Sin observaciones |
| **Arquitectura** | MVC, migraciones versionadas (18), Form Requests, Policies, Spatie permissions |
| **Base de datos** | MySQL 8 (producción), SQLite :memory: (pruebas) |
| **Dependencias clave** | `spatie/laravel-permission`, `barryvdh/laravel-dompdf`, Pest |

### 1.3 Funcionalidades implementadas (resumen ejecutivo)

| Módulo | Actor(es) | Qué hace |
|---|---|---|
| **Autenticación y usuarios** | Admin | CRUD usuarios, 4 roles (admin, coordinador, instructor, alumno), 36 permisos Spatie, activación/desactivación, no auto-baja |
| **Catálogos** | Admin | Departamentos, carreras, ubicaciones con integridad referencial (no borrado si hay relacionados) |
| **Semestres** | Admin/Sistema | Ventana de inscripción (5–10 días), duración (3–5 meses), cierre automático diario (00:05) |
| **Actividades** | Coordinador | CRUD acotado a su departamento, asociación a carreras, estado `disponible`, movimiento al semestre vigente |
| **Grupos** | Coordinador | CRUD con horarios (rejilla 07:00–20:00), instructor, ubicación, cupos, estatus; conflictos en 4 reglas (interno, instructor, ubicación, cupo vs capacidad) |
| **Inscripciones** | Alumno / Coordinador | Una sola activa por alumno, dentro de ventana, cupo atómico, correo encolado, baja lógica (historial + libera cupo) |
| **Calificaciones** | Instructor | Desempeño `excelente/bueno/malo` + observaciones; estatus `aprobado/reprobado`; créditos suman/restan en transacción |
| **Dashboards** | Coordinador / Admin / Instructor | Resumen por departamento (coordinador/admin) o grupos propios (instructor); alumno sin dashboard |
| **Reportes** | Admin | Padrón alumnos, monitor inscripciones (filtros + totales), últimos accesos — solo lectura |
| **Documentos (CSV/PDF)** | Instructor / Alumno | CSV alumnos grupo, PDF asistencia (solo activos), PDF horario alumno (desde historial), PDF constancia (solo aprobados) |
| **Perfil propio** | Todos | Datos de contacto (nombre, apellidos, email, teléfono) + cambio de contraseña (`current_password`) |

### 1.4 Correcciones y mejoras del Sprint 8 (cierre)

| # | Defecto | Archivo(s) | Solución |
|---|---|---|---|
| 1 | Dashboard instructor → 403 en «Alumnos inscritos» | `dashboard-instructor.blade.php` | Enlace a `grupos.index` |
| 2 | Selector de instructores mostraba inactivos al editar | `GrupoController.php` | `whereHas` con closure anidado para agrupar `OR` |
| 3 | Alumno veía grupo de actividad no disponible por URL directa | `GrupoPolicy.php` | `view` exige `actividad.disponible` |
| 4 | Roles huérfanos en `model_has_roles` al borrar usuario | `UsuarioController.php` | `syncRoles([])` en transacción `destroy` |
| 5 | `cupo_maximo` editable por debajo de `cupo_ocupado` | `GuardarGrupoRequest.php` | Validación `after()` comparando con grupo existente |
| 6 | Cualquier `QueryException` → «inscripción activa» | `InscripcionController.php` | Solo SQLSTATE `23000` (único) se traduce; resto propaga |
| 7 | Horario solo en inscripción activa | `InscripcionController`, `InscripcionPolicy`, `inscripciones/index` | Nueva ruta `inscripciones/{inscripcion}/horario.pdf` + habilidad `horario`; botón en historial |

**Limpieza:** ruta `/test-email`, seeder `InsertAlumnosProgramacionCompetitivaSeeder`, vista `welcome.blade.php`, textos «pendiente sprints» en panel y semestres.

---

## 2. Conclusiones

### 2.1 Objetivos alcanzados

1. **Cobertura funcional completa:** Los 15 requisitos funcionales (RF-01 a RF-15) y los 6 no funcionales (RNF-01 a RNF-06) están **Cumplidos** con evidencia en código y pruebas.
2. **Arquitectura mantenible:** Separación estricta de responsabilidades (Controladores → Form Requests → Policies → Servicios), sin lógica en vistas, migraciones versionadas e idempotentes.
3. **Seguridad por diseño:** Autorización centralizada en Spatie + Policies + Middleware; validación en servidor; contraseñas Bcrypt (`hashed` cast); CSRF en todos los formularios; neutralización de fórmulas en CSV.
4. **Integridad transaccional:** 11 transacciones atómicas cubren alta/edición/baja de usuarios, grupos (con horarios), inscripciones (cupo), calificaciones (estatus + créditos).
5. **Suite de pruebas robusta:** 331 pruebas Pest (Feature) con `RefreshDatabase`, datos de apoyo en `Escenarios`, `withoutVite()`, `travelTo()` para semestres; CI en GitHub Actions.
6. **Documentación viva:** `docs/` con contexto, convenciones, bitácora, requisitos trazados a HU/RF, un documento técnico por sprint y capítulo académico (Cap. IV).

### 2.2 Decisiones técnicas clave y su impacto

| Decisión | Justificación | Impacto |
|---|---|---|
| **Laravel 13 + Tailwind 4 (no Stisla/Bootstrap)** | Stack moderno, soporte a largo plazo, componentes Blade propios | UI consistente, responsive, sin dependencias JS externas |
| **Spatie como única fuente de rol** (`tipo_usuario` derivado) | Evita inconsistencia entre rol y columna legacy | Permisos centralizados, UI de roles/permisos funcional |
| **Migraciones inmutables + nuevas para cambios** | Trazabilidad, `migrate:fresh --seed` reproducible | Cero deuda de migraciones editadas |
| **SQLite en pruebas / MySQL 8 en producción** | Velocidad en CI, fidelidad en despliegue | Suite rápida (≈80 s) y compatible con motor real |
| **Baja lógica (`dado_de_baja`) en inscripciones** | Conserva historial, libera cupo, permite re-inscripción | Cumple HU-19 sin `DELETE` cascada problemático |
| **Calificaciones y créditos en una transacción** | Evita duplicados, negativos o desfasajes | RNF-03 (Integridad) demostrado |
| **PDF con DomPDF + vistas Blade** | Reutiliza plantillas, fuentes en `storage/fonts` | 4 documentos generados sin librería externa pesada |
| **Perfil propio sin permisos nuevos** | Cualquier usuario autenticado edita lo suyo | RF-04 cerrado sin ampliar matriz de permisos |

### 2.3 Limitaciones y trabajo futuro (fuera de alcance actual)

| Ítem | Estado | Comentario |
|---|---|---|
| `log_acceso` histórica (bitácora de cada login) | **No implementada** | El reporte de accesos usa `USUARIO.ultimo_acceso`; la tabla del Sprint 0 no se pobló. |
| Recuperación de contraseña (SMTP + token) | **Parcial (RF-16 propuesto)** | Correo de confirmación funciona (Sprint 4); *reset password* requiere flujo `passwords` table + notificación. |
| Eliminación de semestres | **Descartada por diseño** | Solo cierre/edición; integridad de datos. |
| Asignación múltiple de coordinador por departamento | **Descartada** | Unicidad estricta (`id_usuario` + `id_departamento` unique). |
| Notificaciones *in-app* / tiempo real | **No requerido** | Solo correo encolado (Sprint 4). |

### 2.4 Lecciones aprendidas

1. **Pruebas primero** (`Nada sin pruebas`) evitó regresiones en cada sprint; la suite creció de 22 a 329 sin *flakiness*.
2. **Convenciones escritas** (`docs/convenciones.md`) alinearon a todo el equipo (humano + IA) en estilo, arquitectura y flujo Git.
3. **Bitácora inmutable** (`docs/bitacora.md`) sirvió como *changelog* técnico y evidencia para el asesor.
4. **Revisión final (Sprint 8)** detectó 6 defectos reales y código muerto que habrían llegado a producción.
5. **Documentación académica paralela** (Capítulo IV) obligó a trazar RF ↔ HU ↔ pruebas ↔ capturas, mejorando la calidad del código.

---

## 3. Fuentes de consulta

### 3.1 Documentación oficial del proyecto (carpeta `docs/`)

| Archivo | Descripción |
|---|---|
| `docs/README.md` | Índice general, stack, comandos, cuentas de prueba, mapa de carpetas |
| `docs/contexto.md` | Modelo de datos, roles/permisos, reglas de negocio, decisiones técnicas, entorno |
| `docs/convenciones.md` | Reglas obligatorias: flujo, comandos, estilo, pruebas, base de datos, Git, secrets |
| `docs/bitacora.md` | Registro cronológico inmutable de cada sprint/cambio (2026-10-17 → 2026-11-25) |
| `docs/requisitos.md` | 15 RF + 6 RNF con estado, evidencia y trazabilidad RF↔HU; brechas y propuestas |
| `docs/contenedor.md` | Docker Compose, imagen, publicación |
| `docs/decisiones/` | Decisiones resueltas (ej. `borrado-de-grupos.md`) |
| `docs/sprints/` | Un `.md` por sprint (01–08) + `capitulo-4-sprints.md` (documento académico) |

### 3.2 Código fuente clave (rutas relativas a la raíz)

| Área | Archivos representativos |
|---|---|
| **Autenticación y usuarios** | `app/Http/Controllers/Auth/`, `app/Http/Controllers/UsuarioController.php`, `app/Models/User.php` |
| **Permisos y políticas** | `database/seeders/RolesYPermisosSeeder.php`, `app/Policies/*.php`, `bootstrap/app.php` (middleware) |
| **Catálogos y semestres** | `app/Http/Controllers/{Departamento,Carrera,Ubicacion,Semestre}Controller.php`, `app/Models/Semestre.php` |
| **Actividades y grupos** | `app/Http/Controllers/{Actividad,Grupo,Horario}Controller.php`, `app/Services/ServicioConflictos.php` |
| **Inscripciones** | `app/Http/Controllers/InscripcionController.php`, `app/Models/Inscripcion.php`, `app/Mail/InscripcionConfirmada.php` |
| **Calificaciones y créditos** | `app/Http/Controllers/CalificacionController.php`, `app/Models/Calificacion.php` |
| **Dashboards y reportes** | `app/Http/Controllers/{Panel,Reporte}Controller.php`, `resources/views/partials/dashboard-*.blade.php` |
| **Documentos (CSV/PDF)** | `app/Http/Controllers/{Grupo,Inscripcion}Controller.php` (métodos `exportarAlumnos`, `descargarAsistencia`, `descargarHorario*`, `descargarConstancia`), `resources/views/pdf/*.blade.php` |
| **Perfil propio** | `app/Http/Controllers/PerfilController.php`, `app/Http/Requests/{ActualizarPerfil,ActualizarContrasena}Request.php`, `resources/views/perfil/edit.blade.php` |
| **Pruebas** | `tests/Feature/*.php`, `tests/Support/Escenarios.php`, `phpunit.xml` (SQLite) |
| **Frontend** | `resources/views/components/*.blade.php`, `resources/css/app.css`, `resources/js/{app,grupo-horarios}.js`, `vite.config.js` |

### 3.3 Referencias externas utilizadas

| Tecnología | Versión | Enlace oficial |
|---|---|---|
| Laravel Framework | 13.37.0 | https://laravel.com/docs/13.x |
| Pest (Testing) | 5.x | https://pestphp.com/docs |
| Spatie Laravel Permission | 8.3.0 | https://spatie.be/docs/laravel-permission |
| Barryvdh DomPDF | 3.1.2 | https://github.com/barryvdh/laravel-dompdf |
| Tailwind CSS | 4.x | https://tailwindcss.com/docs |
| Vite (Laravel) | 1.x | https://laravel.com/docs/13.x/vite |
| MySQL | 8.0.46 | https://dev.mysql.com/doc/refman/8.0/en/ |
| PHP | 8.5.0 (Herd Lite) | https://www.php.net/docs.php |

### 3.4 Documentos del proceso académico

- **Requisitos del sistema.docx** (secc. 4.3.1 y 4.3.2, Tablas 6 y 7) — fuente original de RF y RNF.
- **Product Backlog** (secc. 4.4, Tabla 8) — 27 HU con estimación en puntos.
- **Capítulo IV** (`docs/sprints/capitulo-4-sprints.md`) — Sprints 4–7 documentados con Sprint Backlog, HU, CRC, interfaces (Fig. 21–42), pruebas básicas (P-40–P-85), anexo de capturas.

---

## 4. Estado final del repositorio

| Rama principal | `main` (protegida, `origin/main`) |
|---|---|
| Rama de cierre | `Sprint-8-PruebasyArreglosfinales` (lista para merge) |
| Último commit | `c28db0b` + commits del Sprint 8 (documentación + RF-04 + fixes) |
| Pruebas CI | GitHub Actions (`.github/workflows/ci.yml`) — 331 tests + Pint |
| Despliegue local | `php artisan migrate:fresh --seed` → `php artisan serve` (Herd Lite) |
| Despliegue Docker | `docker compose up -d --build` → http://localhost:8080 |

---

> **Proyecto cerrado.** Todos los requisitos funcionales y no funcionales cumplidos, suite de pruebas en verde, código formateado, documentación completa y versionada.
> Fecha de cierre: **2026-11-25**.