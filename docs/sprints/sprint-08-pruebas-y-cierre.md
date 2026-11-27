# Sprint 8 — Pruebas y cierre del proyecto

**Fecha de entrega:** 2026-11-25
**Estado:** **Entregado** (HU-07, corrección de defectos y limpieza final)
**Historias:** HU-07 (RF-04) — Actualizar mi perfil. Además, revisión de calidad, corrección de
defectos encontrados y limpieza del código temporal de los sprints anteriores.

## Alcance

Último sprint del proyecto. Cierra el único requisito funcional que seguía sin cumplir (RF-04 /
HU-07) y deja el sistema listo para la entrega: se revisó el código completo, se corrigieron los
defectos encontrados, se eliminó el código de prueba que ya no debía viajar en la entrega y se
verificó toda la suite.

## HU-07 · Actualizar mi perfil (RF-04)

- `PerfilController` expone el perfil del **propio** usuario; no recibe el id de otra cuenta, así
  que cada quien solo puede editar lo suyo. Disponible para los cuatro roles porque no depende del
  departamento (los alumnos no tienen uno asignado).
- `GET perfil` muestra dos formularios: **datos personales** y **cambio de contraseña**.
- `PUT perfil` actualiza nombre, apellidos, correo y teléfono con `ActualizarPerfilRequest`; el
  correo se valida único ignorando la propia cuenta. El rol y los datos de perfil (carrera,
  número de control, departamento, especialidad…) **no** se tocan desde aquí: los administra el
  personal del ITO y solo se muestran en modo lectura.
- `PUT perfil/contrasena` cambia la contraseña con `ActualizarContrasenaRequest`: exige la
  contraseña actual (`current_password`), una nueva confirmada y los mismos requisitos de
  fortaleza del alta (mínimo 8 caracteres, con letras y números).
- El enlace al perfil está en la navegación (el nombre del usuario) y en la lista de módulos del
  panel.
- No agrega permisos nuevos: cualquier cuenta activa administra su propio perfil.

## Defectos corregidos en la revisión final

1. **Enlace roto en el dashboard del instructor.** La tarjeta «Alumnos inscritos» apuntaba a
   `inscripciones.index`, pero el instructor no tiene `inscripciones.ver` y recibía un 403. Ahora
   enlaza a sus grupos.
2. **Precedencia `AND`/`OR` al elegir instructor al editar un grupo.** La consulta
   `whereHas('usuario', fn ($q) => $q->where('activo', true)->orWhere('id', $grupo?->id_instructor))`
   se evaluaba como `(correlación AND activo) OR users.id = X`, por lo que **todos** los
   instructores —incluidos los inactivos— aparecían en el selector al editar. Se agrupó el `OR` en
   un closure anidado.
3. **La política de grupos no validaba `actividad.disponible`.** El catálogo filtraba por
   disponibilidad, pero por URL directa (`/grupos/{id}`) un alumno podía abrir un grupo de una
   actividad no disponible. `GrupoPolicy@view` ahora exige que la actividad esté disponible.
4. **Roles huérfanos al eliminar usuarios.** Spatie no borra en cascada `model_has_roles`; al
   eliminar una cuenta quedaban filas de rol sin dueño. `UsuarioController@destroy` limpia las
   asignaciones (`syncRoles([])`) dentro de la misma transacción.
5. **Cupo máximo por debajo de los inscritos.** Al editar un grupo se podía bajar `cupo_maximo` por
   debajo de `cupo_ocupado`. `GuardarGrupoRequest` ahora lo rechaza con un mensaje claro.
6. **Errores de base de datos enmascarados como «inscripción activa».** `InscripcionController@store`
   traducía cualquier `QueryException` a ese aviso. Ahora solo traduce la violación del índice único
   de inscripción activa (SQLSTATE `23000`) y propaga cualquier otro fallo.

## Limpieza de código temporal

- Se eliminó la ruta de prueba `GET /test-email` (enviaba un correo real con datos reales a una
  dirección personal y era accesible para cualquier usuario autenticado) y sus imports.
- Se eliminó el seeder temporal `InsertAlumnosProgramacionCompetitivaSeeder` (instructor
  hardcodeado y alumnos falsos; no estaba registrado en `DatabaseSeeder`).
- Se eliminó la vista scaffold `resources/views/welcome.blade.php` (`/` redirige a `/login`).
- Se quitaron textos obsoletos del panel («se habilitan en los siguientes sprints») y del detalle
  de semestre («Pendiente, sprints 3 a 5»).

## Cierre de HU-26 (horario del alumno)

El horario ya se puede descargar desde **cualquier** inscripción del historial, no solo desde la
activa: se agregó `InscripcionController@descargarHorarioInscripcion` con la ruta
`GET inscripciones/{inscripcion}/horario.pdf` y la habilidad `horario` de `InscripcionPolicy` (solo
el propio alumno). La columna «Horario» del historial ofrece el botón en todas las inscripciones.

## Pruebas

- `tests/Feature/PerfilTest.php` (9 pruebas): login obligatorio, perfil visible para los cuatro
  roles, enlace en la navegación, actualización de datos, correo de otra cuenta rechazado, rol y
  datos de perfil inmutables desde el perfil, cambio de contraseña correcto, contraseña actual
  incorrecta y validación de confirmación/fortaleza.
- `tests/Feature/DashboardDepartamentoTest.php` (+1): el dashboard del instructor no enlaza a
  inscripciones.
- `tests/Feature/GruposCrudTest.php` (+2): no se baja el cupo máximo por debajo de los inscritos y
  no se ofrecen instructores inactivos al editar.
- `tests/Feature/VisibilidadAlumnoTest.php` (+1): el alumno no ve el detalle de un grupo de una
  actividad no disponible.
- `tests/Feature/UsuariosCrudTest.php` (+1): al eliminar un usuario se limpian sus roles.

**Verificación:** `php artisan test` → **325 pruebas, 1325 aserciones, en verde**;
`vendor\bin\pint --test` sin observaciones.

## Pendiente

Ninguno. Con HU-07 se cierra el último requisito funcional del proyecto.
