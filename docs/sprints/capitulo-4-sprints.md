# Capítulo IV. Desarrollo (continuación: sprints 4 a 7)

> **Nota de alcance.** Este documento continúa la numeración de la sección 4.8 y cubre las
> iteraciones 4 a 7 del proyecto. No modifica el contenido de las secciones 4.6 a 4.8 ni el
> documento original en Word. La Tabla 8 del documento original asigna HU-24 al Sprint 6; el
> cierre real del proyecto la entregó en el Sprint 7, junto con HU-25 a HU-27. Aquí se documenta
> el cierre real.
>
> **Nota sobre HU-07.** El documento original presenta HU-07 («Actualizar mi perfil») como parte
> del Sprint 1, pero en el código no existe una implementación equivalente. Para no atribuir un
> entregable que no está respaldado por el repositorio, esta continuación no la incluye como
> historia cerrada; queda como pendiente de alcance.
>
> **Nota de estimación.** Las horas y los responsables de los Sprint Backlog son una propuesta
> editable de documentación. El equipo debe confirmarlos antes de publicar el capítulo. Los
> puntos de historia y las prioridades provienen del Product Backlog del proyecto.

## 4.9 Iteración 4: Sprint 4 — Inscripción de alumnos

### 4.9.1 Planificación del Sprint

**Sprint Goal:** que los alumnos se inscriban con validación de cupo y reciban confirmación por
correo.

Se seleccionaron las historias HU-17, HU-18 y HU-19, con un total de 14 puntos de historia. La
iteración se apoya en los grupos y horarios del Sprint 3 y en el semestre activo del Sprint 2: la
inscripción solo se permite dentro de la ventana de inscripción, sobre grupos abiertos del periodo
vigente y de actividades disponibles para la carrera del alumno. La baja se resuelve como cambio de
estatus para conservar el historial y liberar el lugar.

**Tabla 15. Sprint Backlog del Sprint 4**

| HU | Tareas | Responsable | Horas |
|---|---|---|---:|
| HU-17 | Consulta de grupos inscribibles con `Grupo::scopeInscribiblesPara`; validaciones de ventana, periodo, estatus, actividad, carrera y cupo; alta atómica con transacción; índice único de inscripción activa; catálogo del alumno y sección «Mi inscripción»; pruebas de cupo, duplicados y concurrencia. | Martínez Rodríguez Edwin Jovanny | 20 |
| HU-18 | Mailable `InscripcionConfirmada` en cola; plantilla de correo con los datos de la inscripción; manejo del fallo con `Log::error`; pruebas de encolado y de tolerancia al fallo. | Merino Cruz Yael Trinidad | 8 |
| HU-19 | Vista de gestión con filtros por actividad, estatus y alumno; baja lógica transaccional; liberación de cupo; `InscripcionPolicy@baja`; cancelación de la propia inscripción por el alumno; pruebas de alcance y doble baja. | Delgado Molina Karla Rocío | 10 |
| — | Pruebas básicas del Sprint, revisión de vistas e integración en GitHub. | Todo el equipo | 6 |
| **Total** | | | **44** |

### 4.9.2 Historias de usuario

#### HU-17 · Inscribirse a un grupo

| Campo | Valor |
|---|---|
| Número | 17 |
| Usuario | Alumno |
| Nombre historia | Inscribirse a un grupo |
| Prioridad en negocio | Alta |
| Riesgo en desarrollo | Alto |
| Puntos estimados | 8 |
| Iteración asignada | 4 |
| Programador responsable | Por confirmar |

**Descripción:** como alumno quiero inscribirme a un grupo de una actividad complementaria de mi
carrera para asegurar mi lugar en el periodo vigente.

**Validación:**

- El alumno debe tener perfil de alumno y el permiso `inscripciones.crear`.
- La ventana de inscripción debe estar abierta y debe existir un semestre activo.
- El grupo debe pertenecer al periodo activo, estar `abierta`, tener cupo y corresponder a una
  actividad `disponible` dirigida a la carrera del alumno.
- Solo se permite una inscripción activa por alumno (`inscrito` o `cursando`).
- El cupo se descuenta de forma atómica; si dos alumnos compiten por el último lugar, solo uno
  obtiene la inscripción.
- Al confirmar el alta, el sistema redirige a la pantalla de inscripciones con un mensaje de éxito.

#### HU-18 · Recibir correo de confirmación

| Campo | Valor |
|---|---|
| Número | 18 |
| Usuario | Alumno |
| Nombre historia | Recibir correo de confirmación |
| Prioridad en negocio | Media |
| Riesgo en desarrollo | Bajo |
| Puntos estimados | 3 |
| Iteración asignada | 4 |
| Programador responsable | Por confirmar |

**Descripción:** como alumno quiero recibir un correo con los datos de mi inscripción para tener
constancia de la actividad, el grupo, el horario y el lugar asignados.

**Validación:**

- El correo se encola después de confirmar la inscripción.
- El mensaje incluye actividad, grupo, instructor, lugar, horario, periodo y fecha de inscripción.
- Si el correo falla, la inscripción se conserva y el error se registra en el log.
- El fallo del correo no revierte el cupo ni el registro de la inscripción.

#### HU-19 · Dar de baja a un alumno

| Campo | Valor |
|---|---|
| Número | 19 |
| Usuario | Coordinador / Alumno |
| Nombre historia | Dar de baja a un alumno |
| Prioridad en negocio | Media |
| Riesgo en desarrollo | Medio |
| Puntos estimados | 3 |
| Iteración asignada | 4 |
| Programador responsable | Por confirmar |

**Descripción:** como coordinador quiero dar de baja a un alumno de una actividad de mi departamento
para liberar su lugar sin perder el historial; el alumno también puede cancelar su propia
inscripción.

**Validación:**

- El coordinador solo ve y da de baja inscripciones de los grupos de su departamento; el
  administrador tiene alcance total y el alumno solo puede cancelar su propia inscripción.
- La baja cambia el estatus a `dado_de_baja`, conserva la fila y libera un lugar del cupo en la
  misma transacción.
- Solo se dan de baja inscripciones activas; una segunda baja muestra un error y no descuenta el
  cupo otra vez.
- El listado se filtra por actividad, estatus y nombre, correo o número de control del alumno.
- El alumno conserva la inscripción en su historial y puede volver a inscribirse después de la baja
  si se cumplen las condiciones del periodo.

### 4.9.3 Tarjetas CRC

**Clase: Inscripcion**

| Responsabilidades | Colaboradores |
|---|---|
| Guardar el alumno, el grupo, la fecha y el estatus de la inscripción. | Alumno. |
| Distinguir los estatus activos (`inscrito` y `cursando`) del historial. | Grupo. |
| Relacionar la inscripción con su calificación. | Calificacion. |
| Conservar las bajas sin eliminar el registro. | — |

**Clase: Grupo**

| Responsabilidades | Colaboradores |
|---|---|
| Conocer su cupo máximo, el cupo ocupado y los lugares disponibles. | Actividad. |
| Determinar si es inscribible para un alumno y un semestre. | Semestre. |
| Descontar y liberar el cupo de forma atómica. | Inscripcion. |
| Aportar el horario, el instructor y la ubicación a la confirmación. | Horario. |

**Clase: InscripcionController**

| Responsabilidades | Colaboradores |
|---|---|
| Mostrar el catálogo de grupos y la inscripción activa del alumno. | Inscripcion. |
| Validar la ventana, el periodo, el estatus, la carrera y el cupo antes de inscribir. | Grupo. |
| Ejecutar el alta y la baja dentro de una transacción. | Semestre. |
| Encolar el correo de confirmación sin deshacer el alta si falla. | InscripcionConfirmada. |
| Mostrar la gestión de inscripciones al coordinador y al administrador. | InscripcionPolicy. |

**Clase: InscripcionPolicy**

| Responsabilidades | Colaboradores |
|---|---|
| Autorizar la baja del propio alumno o del coordinador del departamento. | User. |
| Distinguir el alcance del coordinador, del administrador y del alumno. | Inscripcion. |
| Impedir el acceso del instructor a las inscripciones. | Grupo. |

**Clase: InscripcionConfirmada**

| Responsabilidades | Colaboradores |
|---|---|
| Construir el asunto y el cuerpo del correo con los datos de la inscripción. | Inscripcion. |
| Enviarse en cola después de confirmar el alta. | Cola de Laravel. |
| Aportar la plantilla HTML del correo. | Vista `mail.inscripcion-confirmada`. |

### 4.9.4 Interfaces de Usuario

**Catálogo de grupos disponibles**

[Captura: pantalla de inscripciones del alumno con el aviso de la ventana de inscripción, la sección «Mi inscripción» y la tabla de grupos disponibles.]

**Figura 21. Catálogo de grupos disponibles (vista del alumno)**

La Figura 21 muestra la pantalla de inscripciones del alumno. En la parte superior se indica si la
ventana de inscripción está abierta o cerrada; cuando está abierta, se muestra la fecha y hora de
cierre. La tabla presenta actividad, créditos, grupo, instructor, horario, lugar y cupo disponible.
El botón «Inscribirme» solo aparece cuando la ventana está abierta y el alumno no tiene una
inscripción activa. Los grupos llenos, cerrados, de otro periodo o de actividades que no
corresponden a la carrera del alumno no se muestran.

**Mi inscripción activa**

[Captura: tarjeta «Mi inscripción» con actividad, grupo, instructor, lugar, horario, fecha de inscripción y los botones «Descargar horario PDF» y «Cancelar mi inscripción».]

**Figura 22. Mi inscripción activa**

La Figura 22 presenta la tarjeta «Mi inscripción», que aparece cuando el alumno ya tiene una
inscripción activa. Se muestran la actividad, el grupo, el instructor, el lugar, el horario y la
fecha de inscripción, además del estatus vigente. Desde esta sección el alumno puede descargar su
horario en PDF o cancelar su propia inscripción; la cancelación solicita confirmación y conserva el
registro en el historial.

**Historial de inscripciones**

[Captura: tabla de historial del alumno con actividad, grupo, semestre, fecha, estatus, calificación y constancia.]

**Figura 23. Historial de inscripciones del alumno**

La Figura 23 muestra el historial de las inscripciones que ya no están activas. La tabla incluye
actividad, grupo, semestre, fecha, estatus, calificación y una columna de constancia. Las
inscripciones dadas de baja se identifican con su etiqueta y permanecen visibles para conservar la
trazabilidad. Cuando una actividad está aprobada y tiene calificación registrada, aparece el botón
«PDF» para descargar la constancia.

**Correo de confirmación**

[Captura: correo recibido por el alumno con el asunto «Inscripción confirmada» y la tabla de datos de la actividad, grupo, instructor, lugar, horario, periodo y fecha.]

**Figura 24. Correo de confirmación de la inscripción**

La Figura 24 muestra el correo que recibe el alumno después de una inscripción exitosa. El mensaje
incluye el nombre del alumno, la actividad, el grupo, el instructor, el lugar, el horario, el
periodo y la fecha de inscripción. El correo se envía en cola; si el servicio de correo falla, la
inscripción no se pierde y el error queda registrado para revisión.

**Gestión de inscripciones**

[Captura: pantalla de gestión del coordinador con filtros por actividad, estatus y alumno, y tabla de inscripciones con la acción «Dar de baja».]

**Figura 25. Gestión de inscripciones (vista del coordinador)**

La Figura 25 muestra la vista de gestión que utiliza el coordinador para consultar las
inscripciones de los grupos de su departamento. Los filtros permiten acotar por actividad, estatus y
nombre, correo o número de control del alumno. La tabla presenta alumno, carrera, actividad, grupo,
fecha, estatus y la acción «Dar de baja», disponible solo para inscripciones activas. El
administrador ve el mismo módulo con alcance total.

### 4.9.5 Pruebas básicas (Sprint 4)

**Tabla 19. Pruebas del Sprint 4 — inscripción de alumnos**

| Código | Historia | Pasos de ejecución | Resultado esperado | Evaluación |
|---|---|---|---|---|
| P-40 | 17 | Con ventana abierta y cupo disponible, inscribir a un alumno en un grupo de su carrera. | La inscripción se registra, el cupo aumenta y se muestra el mensaje de éxito. | |
| P-41 | 17 | Intentar la inscripción con la ventana cerrada. | El sistema rechaza la operación e indica que la ventana no está abierta. | |
| P-42 | 17 | Inscribir a un alumno en un grupo que ya alcanzó su cupo máximo. | El sistema rechaza la inscripción e indica que ya no hay cupo. | |
| P-43 | 17 | Inscribir al mismo alumno en un segundo grupo mientras conserva una inscripción activa. | El sistema rechaza la segunda inscripción y muestra la actividad que ya tiene. | |
| P-44 | 17 | Inscribir a un alumno en una actividad que no está dirigida a su carrera. | El sistema rechaza la inscripción e indica que la actividad no corresponde a su carrera. | |
| P-45 | 17 | Intentar inscribirse en un grupo cerrado o de un periodo distinto al activo. | El sistema rechaza la operación con el motivo correspondiente. | |
| P-46 | 17 | Abrir el catálogo con grupos llenos, cerrados y de otras carreras. | El catálogo solo muestra los grupos inscribibles para el alumno. | |
| P-47 | 18 | Inscribirse con el servicio de correo disponible. | La inscripción se confirma y el correo de confirmación queda encolado. | |
| P-48 | 18 | Simular un fallo del servicio de correo durante la inscripción. | La inscripción se conserva y el error se registra en el log. | |
| P-49 | 19 | Dar de baja una inscripción activa desde la gestión del coordinador. | El estatus cambia a «Dado de baja», el cupo se libera y el historial se conserva. | |
| P-50 | 19 | Intentar dar de baja por segunda vez la misma inscripción. | El sistema muestra un error y no descuenta el cupo otra vez. | |
| P-51 | 19 | Dar de baja desde un coordinador de otro departamento o desde un instructor. | El sistema bloquea la operación (403) y no modifica la inscripción. | |

Fuente: Elaboración propia.

## 4.10 Iteración 5: Sprint 5 — Calificaciones y créditos

### 4.10.1 Planificación del Sprint

**Sprint Goal:** que los instructores califiquen y los créditos se actualicen automáticamente.

Se seleccionaron las historias HU-20 y HU-21, con un total de 8 puntos de historia. La iteración
aprovecha las inscripciones activas del Sprint 4: el instructor califica a los alumnos de sus
grupos, el estatus de la inscripción pasa a aprobado o reprobado y, en la misma transacción, se
ajusta el acumulado de créditos del alumno. La calificación es única por inscripción y se puede
modificar sin duplicar los créditos.

**Tabla 16. Sprint Backlog del Sprint 5**

| HU | Tareas | Responsable | Horas |
|---|---|---|---:|
| HU-20 | Formulario de calificación con desempeño y observaciones; `CalificacionController` con `updateOrCreate`; cambio de estatus de la inscripción; `InscripcionPolicy` de lectura y edición; vista de alumnos del grupo; pruebas de alcance y validación. | Delgado Molina Karla Rocío | 14 |
| HU-21 | Ajuste transaccional de `creditos_acumulados` con `lockForUpdate`; suma, descuento y no duplicidad; pruebas de créditos, reversión y acumulado no negativo. | Merino Cruz Yael Trinidad | 8 |
| — | Pruebas básicas del Sprint, revisión de vistas e integración en GitHub. | Todo el equipo | 6 |
| **Total** | | | **28** |

### 4.10.2 Historias de usuario

#### HU-20 · Registrar calificación

| Campo | Valor |
|---|---|
| Número | 20 |
| Usuario | Instructor |
| Nombre historia | Registrar calificación |
| Prioridad en negocio | Alta |
| Riesgo en desarrollo | Medio |
| Puntos estimados | 5 |
| Iteración asignada | 5 |
| Programador responsable | Por confirmar |

**Descripción:** como instructor quiero registrar o modificar la calificación de los alumnos
inscritos en mis grupos para acreditar su participación con un desempeño cualitativo y
observaciones opcionales.

**Validación:**

- Solo el instructor del grupo puede registrar o modificar la calificación; el coordinador consulta
  en modo lectura y el administrador tiene alcance total.
- La calificación es única por inscripción; modificar no duplica la fila.
- El desempeño es obligatorio y debe ser `excelente`, `bueno` o `malo`; las observaciones son
  opcionales y de hasta 255 caracteres.
- Al guardar, la inscripción pasa a `aprobado` con `bueno` o `excelente`, y a `reprobado` con
  `malo`.
- No se califica una inscripción dada de baja, ni siquiera desde el administrador.
- El alumno ve su propia calificación y observaciones en el historial; no ve a sus compañeros.
- El coordinador del departamento puede consultar las calificaciones de sus grupos sin editarlas.

#### HU-21 · Actualizar créditos acumulados

| Campo | Valor |
|---|---|
| Número | 21 |
| Usuario | Sistema |
| Nombre historia | Actualizar créditos acumulados |
| Prioridad en negocio | Alta |
| Riesgo en desarrollo | Alto |
| Puntos estimados | 3 |
| Iteración asignada | 5 |
| Programador responsable | Por confirmar |

**Descripción:** como sistema quiero sumar o descontar los créditos de la actividad cuando cambia el
estatus de la inscripción para mantener actualizado el acumulado del alumno sin duplicados ni
saldos negativos.

**Validación:**

- Al pasar a `aprobado` desde otro estatus, se suman los créditos configurados en la actividad.
- Al revertir de `aprobado` a `reprobado`, se descuentan los mismos créditos.
- Cambiar entre `excelente` y `bueno` no duplica los créditos porque ambos mantienen el estatus
  `aprobado`.
- El descuento solo se aplica si el acumulado alcanza; nunca queda en negativo.
- La calificación, el estatus y el ajuste de créditos se guardan en una sola transacción; si algo
  falla, se revierte todo.
- Una inscripción dada de baja no se califica ni ajusta créditos.

### 4.10.3 Tarjetas CRC

**Clase: Calificacion**

| Responsabilidades | Colaboradores |
|---|---|
| Guardar el desempeño cualitativo y las observaciones. | Inscripcion. |
| Garantizar una sola calificación por inscripción. | — |
| Traducir el desempeño a la decisión de aprobación o reprobación. | InscripcionController. |

**Clase: Inscripcion**

| Responsabilidades | Colaboradores |
|---|---|
| Mantener el estatus de la inscripción (`inscrito`, `cursando`, `aprobado`, `reprobado`, `dado_de_baja`). | Calificacion. |
| Exponer su calificación y su grupo. | Grupo. |
| Distinguir las inscripciones activas de las cerradas. | Alumno. |

**Clase: CalificacionController**

| Responsabilidades | Colaboradores |
|---|---|
| Mostrar el formulario de calificación con los datos del alumno y del grupo. | Inscripcion. |
| Validar el desempeño y las observaciones. | Calificacion. |
| Guardar la calificación y cambiar el estatus en una transacción. | Alumno. |
| Ajustar los créditos acumulados sin duplicados ni negativos. | InscripcionPolicy. |

**Clase: Alumno**

| Responsabilidades | Colaboradores |
|---|---|
| Llevar el acumulado de créditos. | Inscripcion. |
| Recibir la suma o el descuento cuando cambia el estatus. | Calificacion. |
| Conservar el historial de sus actividades. | — |

**Clase: InscripcionPolicy**

| Responsabilidades | Colaboradores |
|---|---|
| Autorizar la consulta de la calificación al instructor, al coordinador y al administrador. | User. |
| Autorizar la edición solo al instructor del grupo. | Inscripcion. |
| Impedir la calificación de una inscripción dada de baja. | Grupo. |

### 4.10.4 Interfaces de Usuario

**Alumnos del grupo con calificación**

[Captura: detalle del grupo con la tabla de alumnos inscritos, su estatus, la calificación registrada y la acción «Calificar» o «Editar calificación».]

**Figura 26. Lista de alumnos del grupo con calificación**

La Figura 26 muestra la sección «Alumnos inscritos» del detalle de un grupo. La tabla presenta
alumno, número de control, carrera, estatus, calificación y acciones. El instructor ve la acción
«Calificar» en cada inscripción activa y «Editar calificación» cuando ya existe una calificación.
El coordinador y el administrador pueden consultar la misma lista, pero no editar. El alumno no ve
esta sección.

**Formulario de calificación**

[Captura: formulario «Calificar alumno» con los datos del alumno, las tres tarjetas de desempeño y el campo de observaciones.]

**Figura 27. Formulario de calificación**

La Figura 27 presenta el formulario que utiliza el instructor para calificar. En la parte superior
se muestran los datos del alumno, la actividad, el grupo, el semestre y el estatus de la
inscripción. El desempeño se elige con tres tarjetas: Excelente, Bueno y Malo, cada una con una
descripción breve. El campo de observaciones es opcional y admite hasta 255 caracteres. Si ya
existe una calificación, el formulario aparece en modo de edición y advierte que se modificará la
registrada.

**Calificación registrada**

[Captura: formulario de edición con la calificación actual seleccionada y el aviso de que ya existe una calificación registrada.]

**Figura 28. Edición de una calificación existente**

La Figura 28 muestra el formulario cuando el alumno ya tiene una calificación. El sistema conserva
la selección actual y permite cambiarla sin crear un registro duplicado. Al guardar, se actualiza
la misma fila de calificación y se recalcula el estatus de la inscripción y el acumulado de
créditos.

**Calificación en el historial del alumno**

[Captura: historial del alumno con la columna «Calificación» y las observaciones del instructor.]

**Figura 29. Calificación visible en el historial del alumno**

La Figura 29 muestra cómo el alumno consulta su calificación en el historial de inscripciones. La
columna «Calificación» presenta el desempeño y, si existen, las observaciones del instructor. Esta
vista es de solo lectura y no expone las calificaciones de otros alumnos.

**Consulta de calificaciones del coordinador**

[Captura: detalle del grupo visto por el coordinador, con la lista de alumnos y las calificaciones en modo lectura.]

**Figura 30. Consulta de calificaciones por el coordinador**

La Figura 30 presenta la misma lista de alumnos desde la cuenta del coordinador. El coordinador
puede consultar las calificaciones de los grupos de su departamento, pero no tiene la acción de
edición. El administrador conserva el alcance total y puede calificar en cualquier departamento.

### 4.10.5 Pruebas básicas (Sprint 5)

**Tabla 20. Pruebas del Sprint 5 — calificaciones y créditos**

| Código | Historia | Pasos de ejecución | Resultado esperado | Evaluación |
|---|---|---|---|---|
| P-52 | 20 | Calificar con «Excelente» a un alumno inscrito en el grupo del instructor. | La calificación se guarda y la inscripción pasa a «Aprobado». | |
| P-53 | 20 | Calificar con «Bueno» a un alumno inscrito. | La calificación se guarda y la inscripción pasa a «Aprobado». | |
| P-54 | 20 | Calificar con «Malo» a un alumno inscrito. | La calificación se guarda y la inscripción pasa a «Reprobado». | |
| P-55 | 20 | Modificar una calificación existente de «Excelente» a «Bueno». | Se actualiza la misma calificación, sin duplicar la fila ni los créditos. | |
| P-56 | 20 | Intentar calificar desde un instructor que no imparte el grupo. | El sistema bloquea la operación (403). | |
| P-57 | 20 | Consultar la calificación como coordinador y tratar de editarla como alumno. | El coordinador solo lee; el alumno no puede editar ni ver a sus compañeros. | |
| P-58 | 20 | Intentar calificar una inscripción dada de baja como instructor y como administrador. | El sistema rechaza la operación en ambos casos. | |
| P-59 | 20 | Enviar un desempeño inválido y observaciones de más de 255 caracteres. | El sistema rechaza ambos casos con mensajes de validación. | |
| P-60 | 21 | Aprobar una actividad con créditos configurados. | El acumulado del alumno aumenta exactamente en los créditos de la actividad. | |
| P-61 | 21 | Cambiar de «Excelente» a «Bueno», revertir a «Malo» y volver a aprobar. | No se duplican créditos al cambiar entre aprobatorios, se descuentan al reprobar y se vuelven a sumar al reaprobar. | |
| P-62 | 21 | Revertir a reprobado con un acumulado menor a los créditos de la actividad. | El acumulado no queda en negativo. | |

Fuente: Elaboración propia.

## 4.11 Iteración 6: Sprint 6 — Dashboards y reportes

### 4.11.1 Planificación del Sprint

**Sprint Goal:** que coordinadores y administradores consulten información consolidada.

Se seleccionaron las historias HU-22 y HU-23, con un total de 10 puntos de historia. La iteración
reutiliza los datos de usuarios, actividades, grupos, inscripciones y calificaciones de los sprints
anteriores. El coordinador obtiene un dashboard limitado a su departamento; el administrador obtiene
el dashboard general y reportes de solo lectura sobre alumnos, inscripciones y accesos. No se crean
tablas nuevas: los reportes se calculan con consultas sobre el modelo existente.

**Tabla 17. Sprint Backlog del Sprint 6**

| HU | Tareas | Responsable | Horas |
|---|---|---|---:|
| HU-22 | Permiso `dashboard.ver`; métricas por departamento en `PanelController`; sección de dashboard en `panel.blade.php`; tarjetas de indicadores y grupos recientes; pruebas de alcance por rol. | Martínez Rodríguez Edwin Jovanny | 14 |
| HU-23 | Permiso `reportes.ver`; índice, padrón de alumnos, monitor de inscripciones y reporte de accesos; filtros y totales; enlaces en el panel; pruebas de acceso y filtros. | Merino Cruz Yael Trinidad | 14 |
| — | Pruebas básicas del Sprint, revisión de vistas e integración en GitHub. | Todo el equipo | 6 |
| **Total** | | | **34** |

### 4.11.2 Historias de usuario

#### HU-22 · Consultar dashboard del departamento

| Campo | Valor |
|---|---|
| Número | 22 |
| Usuario | Coordinador / Administrador |
| Nombre historia | Consultar dashboard del departamento |
| Prioridad en negocio | Media |
| Riesgo en desarrollo | Bajo |
| Puntos estimados | 5 |
| Iteración asignada | 6 |
| Programador responsable | Por confirmar |

**Descripción:** como coordinador quiero consultar un resumen de la actividad de mi departamento
para conocer cuántas actividades, grupos, instructores y alumnos tengo, y cómo van las
inscripciones; como administrador quiero ver el mismo resumen para todos los departamentos.

**Validación:**

- El dashboard se muestra en `/panel` y requiere el permiso `dashboard.ver`.
- El coordinador ve solo las métricas de su departamento; el administrador ve el resumen general.
- Se muestran actividades, grupos, instructores, alumnos inscritos, inscripciones activas,
  aprobados, reprobados y grupos sin instructor.
- Se incluye una tabla con los cinco grupos más recientes.
- Un coordinador sin departamento asignado no ve el dashboard y recibe un aviso.
- El instructor y el alumno no tienen acceso al dashboard.

#### HU-23 · Consultar reportes administrativos

| Campo | Valor |
|---|---|
| Número | 23 |
| Usuario | Administrador |
| Nombre historia | Consultar reportes administrativos |
| Prioridad en negocio | Media |
| Riesgo en desarrollo | Medio |
| Puntos estimados | 5 |
| Iteración asignada | 6 |
| Programador responsable | Por confirmar |

**Descripción:** como administrador quiero consultar reportes de solo lectura sobre alumnos,
inscripciones y accesos para dar seguimiento a la operación del sistema sin modificar los datos.

**Validación:**

- El módulo requiere el permiso `reportes.ver`, asignado únicamente al administrador.
- El índice muestra los totales de alumnos, inscripciones, grupos y actividades.
- El padrón de alumnos permite buscar por nombre, correo o número de control y filtrar por carrera;
  muestra semestre, créditos e inscripciones activas.
- El monitor de inscripciones muestra totales por estatus y permite filtrar por estatus, carrera,
  actividad, departamento y semestre.
- El reporte de accesos muestra el último acceso por usuario y permite filtrar por rol y buscar por
  nombre o correo.
- Los enlaces a reportes solo aparecen para el administrador.
- Los reportes no crean, editan ni eliminan registros.

### 4.11.3 Tarjetas CRC

**Clase: PanelController**

| Responsabilidades | Colaboradores |
|---|---|
| Decidir si el usuario tiene dashboard según su rol y su departamento. | User. |
| Calcular las métricas del departamento o del sistema completo. | Departamento. |
| Obtener actividades, grupos, instructores e inscripciones del alcance. | Actividad. |
| Preparar los grupos recientes para la vista. | Grupo. |
| Entregar los datos a `panel.blade.php`. | Inscripcion. |

**Clase: ReporteController**

| Responsabilidades | Colaboradores |
|---|---|
| Mostrar el índice de reportes con los totales generales. | Alumno. |
| Consultar el padrón de alumnos con búsqueda y filtro por carrera. | Carrera. |
| Calcular los totales por estatus y filtrar el monitor de inscripciones. | Inscripcion. |
| Consultar los últimos accesos por usuario y filtrar por rol. | User. |
| Mantener todas las pantallas en modo de solo lectura. | Grupo. |

**Clase: User**

| Responsabilidades | Colaboradores |
|---|---|
| Conocer su rol y su ámbito de departamento. | Role (Spatie). |
| Exponer su último acceso y su estado activo. | CoordinacionDepartamento. |
| Relacionarse con su perfil de alumno o instructor. | Alumno. |
| Servir de base para el filtro por rol de los accesos. | Instructor. |

**Clase: Inscripcion**

| Responsabilidades | Colaboradores |
|---|---|
| Aportar los totales por estatus para el dashboard y el monitor. | Alumno. |
| Distinguir las inscripciones activas de las cerradas. | Grupo. |
| Relacionarse con la actividad y el departamento para el alcance. | Actividad. |

### 4.11.4 Interfaces de Usuario

**Dashboard del coordinador**

[Captura: panel del coordinador con el título «Dashboard del departamento», las tarjetas de métricas y la tabla de grupos recientes.]

**Figura 31. Dashboard del coordinador**

La Figura 31 muestra el dashboard que ve un coordinador al iniciar sesión. El título identifica el
departamento y las tarjetas presentan actividades, grupos, instructores, alumnos inscritos,
inscripciones activas, aprobados, reprobados y grupos sin instructor. La tabla inferior lista los
grupos más recientes con actividad, grupo, instructor, horario, cupo y estatus. Todas las consultas
están limitadas al departamento del coordinador.

**Dashboard general del administrador**

[Captura: panel del administrador con el título «Dashboard general» y métricas de todos los departamentos.]

**Figura 32. Dashboard general del administrador**

La Figura 32 presenta el dashboard del administrador. A diferencia del coordinador, el subtítulo
indica «Todos los departamentos» y las métricas suman la información de todo el sistema. El
administrador conserva los enlaces de consulta a actividades, grupos, usuarios e inscripciones, y
puede revisar los grupos recientes de cualquier departamento.

**Índice de reportes**

[Captura: pantalla «Reportes administrativos» con las tarjetas de totales y los accesos al padrón, monitor de inscripciones y últimos accesos.]

**Figura 33. Índice de reportes administrativos**

La Figura 33 muestra la pantalla de entrada a los reportes. En la parte superior se presentan los
totales de alumnos, inscripciones, grupos y actividades; debajo, tres tarjetas permiten abrir el
padrón de alumnos, el monitor de inscripciones y el reporte de últimos accesos. La pantalla es de
solo lectura y solo está disponible para el administrador.

**Padrón de alumnos**

[Captura: reporte de alumnos con el buscador, el filtro por carrera y la tabla con número de control, alumno, carrera, semestre, créditos e inscripciones activas.]

**Figura 34. Padrón de alumnos**

La Figura 34 presenta el padrón de alumnos. El buscador acepta nombre, correo o número de control y
el filtro permite acotar por carrera. La tabla muestra número de control, alumno con su correo,
carrera, semestre, créditos acumulados e inscripciones activas. El contador superior indica el total
de alumnos que coinciden con el filtro.

**Monitor de inscripciones**

[Captura: monitor de inscripciones con las tarjetas de totales por estatus, los filtros y la tabla de inscripciones.]

**Figura 35. Monitor de inscripciones**

La Figura 35 muestra el monitor de inscripciones. En la parte superior se presentan los totales por
estatus: inscrito, cursando, aprobado, reprobado y dado de baja. Los filtros permiten acotar por
estatus, carrera, actividad, departamento y semestre, además de buscar por alumno. La tabla incluye
alumno, carrera, actividad y grupo, instructor, departamento, fecha y estatus.

**Reporte de últimos accesos**

[Captura: reporte de accesos con los totales de usuarios, cuentas activas, sin acceso y accesos recientes, además de la tabla por usuario.]

**Figura 36. Reporte de últimos accesos**

La Figura 36 presenta el reporte de accesos. Las tarjetas superiores resumen usuarios totales,
cuentas activas, usuarios sin acceso y accesos recientes. La tabla muestra usuario, correo, rol,
tipo, último acceso y estado; el último acceso se expresa en tiempo relativo y se acompaña de la
fecha completa. Los filtros permiten buscar por nombre o correo y acotar por rol.

### 4.11.5 Pruebas básicas (Sprint 6)

**Tabla 21. Pruebas del Sprint 6 — dashboards y reportes**

| Código | Historia | Pasos de ejecución | Resultado esperado | Evaluación |
|---|---|---|---|---|
| P-63 | 22 | Iniciar sesión como coordinador con departamento asignado y abrir `/panel`. | Se muestra el dashboard del departamento con sus métricas. | |
| P-64 | 22 | Comparar las métricas del coordinador con datos de otro departamento. | El dashboard solo cuenta la información de su departamento. | |
| P-65 | 22 | Iniciar sesión como administrador y abrir `/panel`. | Se muestra el dashboard general de todos los departamentos. | |
| P-66 | 22 | Abrir `/panel` como instructor y como alumno. | No se muestra la sección de dashboard. | |
| P-67 | 22 | Abrir `/panel` como coordinador sin departamento asignado. | No se muestra el dashboard y aparece el aviso correspondiente. | |
| P-68 | 23 | Abrir el índice de reportes como administrador y como coordinador, instructor o alumno. | El administrador accede; los demás roles reciben 403. | |
| P-69 | 23 | Revisar el permiso `reportes.ver` y el enlace en el panel. | El permiso es exclusivo del administrador y el enlace solo aparece para él. | |
| P-70 | 23 | Filtrar el padrón de alumnos por carrera y buscar por nombre, correo y número de control. | La tabla muestra solo los alumnos que coinciden y el total se actualiza. | |
| P-71 | 23 | Abrir el monitor de inscripciones y aplicar filtros por estatus, carrera, actividad, departamento y semestre. | Los totales por estatus y la tabla respetan los filtros. | |
| P-72 | 23 | Abrir el reporte de accesos y filtrar por rol y búsqueda. | La tabla muestra los usuarios coincidentes con su último acceso y estado. | |

Fuente: Elaboración propia.

## 4.12 Iteración 7: Sprint 7 — Generación de documentos

### 4.12.1 Planificación del Sprint

**Sprint Goal:** que alumnos e instructores descarguen constancias, horarios y listas en PDF.

Se seleccionaron las historias HU-24, HU-25, HU-26 y HU-27, con un total de 13 puntos de historia.
La iteración reutiliza la información de grupos, inscripciones y calificaciones de los sprints
anteriores. El alcance incluye una exportación CSV para la lista de alumnos, una lista de asistencia
en PDF, el horario del alumno en PDF y la constancia de acreditación. Los documentos respetan el
alcance por rol y no agregan tablas ni permisos nuevos.

**Tabla 18. Sprint Backlog del Sprint 7**

| HU | Tareas | Responsable | Horas |
|---|---|---|---:|
| HU-24 | Exportación CSV de la lista de alumnos con BOM UTF-8 y neutralización de fórmulas; ruta, botón en el detalle del grupo y pruebas de contenido, permisos y grupo vacío. | Delgado Molina Karla Rocío | 6 |
| HU-25 | PDF de lista de asistencia con DomPDF; vista `pdf/asistencia-grupo`; solo alumnos activos; ruta, botón y pruebas de contenido y permisos. | Martínez Rodríguez Edwin Jovanny | 9 |
| HU-26 | PDF de horario con DomPDF; vista `pdf/horario-alumno`; consulta de la inscripción activa; ruta, botón y pruebas de contenido, aviso y permisos. | Merino Cruz Yael Trinidad | 9 |
| HU-27 | Constancia de acreditación en PDF; `InscripcionPolicy@constancia`; validación de inscripción aprobada con calificación; ruta, botón y pruebas de contenido y permisos. | Martínez Rodríguez Edwin Jovanny | 14 |
| — | Pruebas básicas del Sprint, revisión de vistas e integración en GitHub. | Todo el equipo | 6 |
| **Total** | | | **44** |

### 4.12.2 Historias de usuario

#### HU-24 · Exportar lista de alumnos en CSV

| Campo | Valor |
|---|---|
| Número | 24 |
| Usuario | Instructor / Coordinador / Administrador |
| Nombre historia | Exportar lista de alumnos en CSV |
| Prioridad en negocio | Baja |
| Riesgo en desarrollo | Bajo |
| Puntos estimados | 2 |
| Iteración asignada | 7 |
| Programador responsable | Por confirmar |

**Descripción:** como instructor quiero descargar la lista de alumnos de mi grupo en CSV para
consultarla o procesarla fuera del sistema, respetando el alcance de mis grupos.

**Validación:**

- La descarga está disponible en `GET grupos/{grupo}/alumnos.csv` y requiere el permiso
  `calificaciones.ver`.
- El instructor solo descarga sus grupos; el coordinador, los de su departamento; el administrador,
  todos.
- El CSV incluye número de control, nombre, correo, carrera, estatus, calificación, observaciones y
  fecha de inscripción de todas las inscripciones del grupo.
- El archivo usa BOM UTF-8 para que Excel reconozca los acentos.
- Los valores que comienzan con `=`, `+`, `-` o `@` se neutralizan para evitar inyección de
  fórmulas.
- Si el grupo no tiene alumnos, el archivo contiene solo el encabezado.
- El botón «Exportar CSV» solo se muestra a quien puede ver la lista.

#### HU-25 · Descargar lista de asistencia en PDF

| Campo | Valor |
|---|---|
| Número | 25 |
| Usuario | Instructor / Coordinador / Administrador |
| Nombre historia | Descargar lista de asistencia en PDF |
| Prioridad en negocio | Baja |
| Riesgo en desarrollo | Medio |
| Puntos estimados | 3 |
| Iteración asignada | 7 |
| Programador responsable | Por confirmar |

**Descripción:** como instructor quiero descargar la lista de asistencia de mi grupo en PDF para
usarla en clase y registrar la firma de los alumnos.

**Validación:**

- La descarga está disponible en `GET grupos/{grupo}/asistencia.pdf` y requiere el permiso
  `calificaciones.ver`.
- El alcance es el mismo que el de la exportación CSV: instructor, coordinador de su departamento y
  administrador.
- El PDF incluye actividad, grupo, periodo, modalidad, instructor, ubicación, horario y fechas.
- La tabla incluye número de control, alumno, carrera y un espacio para la firma.
- Solo se incluyen alumnos con estatus `inscrito` o `cursando`; las bajas y los ya calificados
  quedan fuera.
- Si el grupo no tiene alumnos activos, el PDF se genera con el mensaje correspondiente.
- El botón «Lista de asistencia PDF» solo se muestra a quien puede ver la lista.

#### HU-26 · Descargar horario en PDF

| Campo | Valor |
|---|---|
| Número | 26 |
| Usuario | Alumno |
| Nombre historia | Descargar horario en PDF |
| Prioridad en negocio | Media |
| Riesgo en desarrollo | Bajo |
| Puntos estimados | 3 |
| Iteración asignada | 7 |
| Programador responsable | Por confirmar |

**Descripción:** como alumno quiero descargar mi horario en PDF para consultar la actividad, el
grupo, el instructor, el lugar y los bloques de clase sin depender de la pantalla.

**Validación:**

- La descarga está disponible en `GET inscripciones/horario.pdf` y requiere el permiso
  `inscripciones.ver`.
- Solo el alumno puede descargar su horario; instructores, coordinadores y administradores reciben
  403.
- El documento se arma a partir de la inscripción activa del alumno (`inscrito` o `cursando`).
- Si no hay inscripción activa, el sistema redirige a la pantalla de inscripciones con un aviso.
- Las inscripciones dadas de baja se ignoran al buscar el horario.
- El PDF incluye los datos del alumno, los de la actividad y una tabla con día, hora, actividad,
  grupo, instructor y lugar.
- Si el grupo no tiene horarios, el documento se genera con el mensaje correspondiente.
- El botón «Descargar horario PDF» solo aparece en «Mi inscripción».

#### HU-27 · Descargar constancia de acreditación

| Campo | Valor |
|---|---|
| Número | 27 |
| Usuario | Alumno |
| Nombre historia | Descargar constancia de acreditación |
| Prioridad en negocio | Alta |
| Riesgo en desarrollo | Medio |
| Puntos estimados | 5 |
| Iteración asignada | 7 |
| Programador responsable | Por confirmar |

**Descripción:** como alumno quiero descargar la constancia de acreditación de una actividad aprobada
para comprobar los créditos y el desempeño obtenidos.

**Validación:**

- La descarga está disponible en `GET inscripciones/{inscripcion}/constancia.pdf` y requiere el
  permiso `inscripciones.ver`.
- `InscripcionPolicy@constancia` exige que la inscripción sea del propio alumno; instructores y
  coordinadores reciben 403.
- Solo se genera para inscripciones `aprobado` con calificación registrada; en cualquier otro caso
  se redirige a la pantalla de inscripciones con un aviso.
- El PDF incluye los datos del alumno, la actividad, el periodo, el grupo, el instructor, los
  créditos, el desempeño, la fecha de acreditación y las firmas del instructor y de la jefatura del
  departamento.
- El botón «PDF» solo aparece en la columna «Constancia» de las actividades aprobadas.

### 4.12.3 Tarjetas CRC

**Clase: GrupoController**

| Responsabilidades | Colaboradores |
|---|---|
| Exportar la lista de alumnos del grupo en CSV. | Grupo. |
| Generar la lista de asistencia en PDF con los alumnos activos. | Inscripcion. |
| Aplicar el alcance de la política del grupo antes de descargar. | GrupoPolicy. |
| Neutralizar fórmulas en las celdas de texto del CSV. | Calificacion. |
| Preparar los datos del grupo y de sus horarios para el PDF. | DomPDF. |

**Clase: InscripcionController**

| Responsabilidades | Colaboradores |
|---|---|
| Generar el horario del alumno a partir de su inscripción activa. | Inscripcion. |
| Redirigir con aviso cuando el alumno no tiene inscripción activa. | Alumno. |
| Generar la constancia de acreditación de una inscripción aprobada. | Calificacion. |
| Verificar que la constancia sea del propio alumno. | InscripcionPolicy. |
| Preparar los datos del alumno, la actividad y el grupo para el PDF. | DomPDF. |

**Clase: InscripcionPolicy**

| Responsabilidades | Colaboradores |
|---|---|
| Autorizar la constancia solo al propio alumno. | User. |
| Exigir el permiso `inscripciones.ver`. | Inscripcion. |
| Impedir que instructores y coordinadores descarguen constancias ajenas. | Alumno. |

**Clase: Grupo**

| Responsabilidades | Colaboradores |
|---|---|
| Aportar actividad, periodo, instructor, ubicación y horarios a los documentos. | Actividad. |
| Distinguir las inscripciones activas para la lista de asistencia. | Inscripcion. |
| Servir de base para el alcance del instructor y del coordinador. | Semestre. |

**Clase: Inscripcion**

| Responsabilidades | Colaboradores |
|---|---|
| Aportar los datos del alumno y el estatus para la constancia y el horario. | Alumno. |
| Relacionar la actividad aprobada con su calificación. | Calificacion. |
| Distinguir las inscripciones activas de las dadas de baja. | Grupo. |

### 4.12.4 Interfaces de Usuario

**Acciones de exportación en el grupo**

[Captura: detalle del grupo con los botones «Lista de asistencia PDF» y «Exportar CSV» en la sección «Alumnos inscritos».]

**Figura 37. Acciones de exportación en el detalle del grupo**

La Figura 37 muestra la sección «Alumnos inscritos» del detalle de un grupo, con los botones «Lista
de asistencia PDF» y «Exportar CSV». Ambos botones aparecen solo para los usuarios que pueden ver la
lista: el instructor del grupo, el coordinador de su departamento y el administrador. El alumno no
ve esta sección.

**CSV abierto en Excel**

[Captura: archivo CSV de alumnos abierto en Excel con las columnas de número de control, nombre, correo, carrera, estatus, calificación, observaciones y fecha de inscripción.]

**Figura 38. Lista de alumnos exportada en CSV**

La Figura 38 muestra el archivo CSV generado por el sistema, abierto en Excel. La primera fila
contiene los encabezados y las siguientes, una inscripción por alumno. Los acentos se visualizan
correctamente gracias al BOM UTF-8. Los valores que podrían interpretarse como fórmulas se muestran
como texto seguro.

**Lista de asistencia en PDF**

[Captura: PDF de lista de asistencia con el encabezado institucional, los datos del grupo y la tabla de alumnos con espacio para la firma.]

**Figura 39. Lista de asistencia del grupo en PDF**

La Figura 39 presenta la lista de asistencia en PDF. El documento incluye el encabezado del
Instituto, el nombre de la actividad y del grupo, el periodo, la modalidad, el instructor, la
ubicación, el horario y las fechas. La tabla enumera a los alumnos activos con número de control,
nombre, carrera y un espacio para la firma; al final se indica el total de alumnos activos y se
reserva un espacio para la firma del instructor.

**Horario del alumno en PDF**

[Captura: PDF de horario con los datos del alumno, los de la actividad y la tabla de bloques de clase.]

**Figura 40. Horario del alumno en PDF**

La Figura 40 muestra el horario del alumno en PDF. El documento identifica al alumno, su número de
control, carrera y semestre, y presenta la actividad, el grupo, el periodo, la modalidad, el
instructor, el lugar y las fechas. La tabla de horario incluye día, hora, actividad, grupo,
instructor y lugar para cada bloque registrado.

**Constancia de acreditación**

[Captura: PDF de constancia con el marco institucional, el texto de acreditación, la tabla de datos y las firmas.]

**Figura 41. Constancia de acreditación en PDF**

La Figura 41 presenta la constancia de acreditación. El documento incluye el encabezado del
Instituto y del departamento, el texto que acredita al alumno, la actividad, el grupo, los créditos,
el periodo, el desempeño, la fecha de acreditación y las firmas del instructor y de la jefatura del
departamento. Solo se genera para inscripciones aprobadas con calificación registrada.

**Constancia en el historial del alumno**

[Captura: historial del alumno con la columna «Constancia» y el botón «PDF» en una actividad aprobada.]

**Figura 42. Acceso a la constancia desde el historial**

La Figura 42 muestra la columna «Constancia» del historial del alumno. El botón «PDF» aparece
únicamente cuando la inscripción está aprobada y tiene calificación registrada; en los demás casos
la columna muestra un guion. Al pulsar el botón, el sistema verifica que la inscripción pertenezca
al alumno y genera el documento.

### 4.12.5 Pruebas básicas (Sprint 7)

**Tabla 22. Pruebas del Sprint 7 — generación de documentos**

| Código | Historia | Pasos de ejecución | Resultado esperado | Evaluación |
|---|---|---|---|---|
| P-73 | 24 | Descargar el CSV de un grupo con alumnos desde la cuenta del instructor. | Se descarga un archivo CSV con el nombre del grupo y las columnas esperadas. | |
| P-74 | 24 | Intentar la descarga como administrador, coordinador del departamento, alumno, instructor ajeno y coordinador de otro departamento. | El administrador y el coordinador del departamento acceden; los demás reciben 403. | |
| P-75 | 24 | Descargar el CSV de un grupo sin alumnos. | El archivo contiene solo la fila de encabezados. | |
| P-76 | 24 | Exportar un alumno cuyo nombre o carrera comienza con `=`, `+`, `-` o `@`. | El valor se neutraliza y no se interpreta como fórmula en Excel. | |
| P-77 | 24 | Abrir el detalle del grupo como alumno y como instructor ajeno. | El botón «Exportar CSV» no se muestra. | |
| P-78 | 25 | Descargar la lista de asistencia de un grupo con alumnos activos y dados de baja. | El PDF incluye los datos del grupo y solo los alumnos activos. | |
| P-79 | 25 | Descargar la asistencia como administrador, coordinador, alumno e instructor ajeno; probar un grupo sin alumnos activos. | Los roles autorizados acceden; los demás reciben 403; el grupo vacío genera el PDF con el mensaje. | |
| P-80 | 26 | Descargar el horario como alumno con inscripción activa. | El PDF incluye los datos del alumno, la actividad y los bloques de horario. | |
| P-81 | 26 | Intentar la descarga sin inscripción activa y con una inscripción dada de baja. | Sin inscripción activa redirige con aviso; la baja se ignora. | |
| P-82 | 26 | Intentar la descarga como administrador, coordinador e instructor; probar un grupo sin horarios. | Los no alumnos reciben 403; el grupo sin horarios genera el PDF con el mensaje. | |
| P-83 | 27 | Descargar la constancia de una inscripción aprobada con calificación. | El PDF incluye los datos del alumno, la actividad, los créditos y el desempeño. | |
| P-84 | 27 | Intentar descargar la constancia de otro alumno, como instructor o coordinador, y de una actividad no aprobada. | Los accesos ajenos reciben 403; la actividad no aprobada redirige con aviso. | |
| P-85 | 27 | Revisar el historial del alumno con actividades aprobadas y no aprobadas. | El botón «PDF» solo aparece en las aprobadas con calificación. | |

Fuente: Elaboración propia.

---

## Anexo interno · Capturas pendientes

> **Eliminar este anexo antes de exportar el documento a Word.** Sirve como lista de trabajo para
> tomar las capturas y verificar que la numeración de figuras coincida con el texto.

| Figura | Captura necesaria | Estado |
|---|---|---|
| 21 | Catálogo de grupos disponibles del alumno, con la ventana de inscripción abierta. | Pendiente |
| 22 | Tarjeta «Mi inscripción» con los botones de horario y cancelación. | Pendiente |
| 23 | Historial del alumno con una actividad aprobada y una dada de baja. | Pendiente |
| 24 | Correo de confirmación recibido en una cuenta de prueba. | Pendiente |
| 25 | Gestión de inscripciones del coordinador con filtros y acción de baja. | Pendiente |
| 26 | Detalle del grupo con la lista de alumnos y la acción de calificar. | Pendiente |
| 27 | Formulario de calificación sin calificación previa. | Pendiente |
| 28 | Formulario de calificación en modo de edición. | Pendiente |
| 29 | Historial del alumno con calificación y observaciones. | Pendiente |
| 30 | Detalle del grupo visto por el coordinador, en modo lectura. | Pendiente |
| 31 | Dashboard del coordinador con métricas de su departamento. | Pendiente |
| 32 | Dashboard general del administrador. | Pendiente |
| 33 | Índice de reportes administrativos. | Pendiente |
| 34 | Padrón de alumnos con filtros aplicados. | Pendiente |
| 35 | Monitor de inscripciones con totales por estatus. | Pendiente |
| 36 | Reporte de últimos accesos con filtros. | Pendiente |
| 37 | Detalle del grupo con los botones de PDF y CSV. | Pendiente |
| 38 | CSV de alumnos abierto en Excel. | Pendiente |
| 39 | PDF de lista de asistencia. | Pendiente |
| 40 | PDF de horario del alumno. | Pendiente |
| 41 | PDF de constancia de acreditación. | Pendiente |
| 42 | Historial del alumno con el botón «PDF» en una actividad aprobada. | Pendiente |

### Verificación de cierre

- **Tablas:** 15 a 18 son los Sprint Backlog; 19 a 22 son las pruebas básicas.
- **Figuras:** 21 a 42; la numeración continúa la Figura 20 del documento original.
- **Pruebas:** P-40 a P-85; la numeración continúa P-39 del Sprint 3.
- **Historias:** HU-17 a HU-27; HU-07 queda fuera de esta continuación por no tener implementación
  en el repositorio.
- **Suite del proyecto al cierre del Sprint 7:** `php artisan test` reporta 309 pruebas y 1265
  aserciones en verde; `vendor\bin\pint --test` no presenta observaciones.
