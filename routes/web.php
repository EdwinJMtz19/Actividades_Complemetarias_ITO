<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SemestreController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\UsuarioController;
use App\Mail\InscripcionConfirmada;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// ── Invitados ────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:20,1');

    Route::get('registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('registro', [RegistroController::class, 'store'])->middleware('throttle:10,1');
});

// ── Sesión iniciada ──────────────────────────────────────────────────
Route::middleware(['auth', 'usuario.activo'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('panel', PanelController::class)->name('panel');

    // Sprint 4 · Inscripción de alumnos. Los alumnos no tienen departamento, por eso va
    // fuera del grupo `departamento.asignado`.
    Route::get('inscripciones', [InscripcionController::class, 'index'])
        ->middleware('permission:inscripciones.ver')->name('inscripciones.index');
    // Sprint 7 - horario del alumno en PDF (HU-26). El controlador valida el perfil de alumno
    // y su inscripción activa.
    Route::get('inscripciones/horario.pdf', [InscripcionController::class, 'descargarHorario'])
        ->middleware('permission:inscripciones.ver')->name('inscripciones.horario.pdf');
    Route::post('inscripciones/{grupo}', [InscripcionController::class, 'store'])
        ->middleware('permission:inscripciones.crear')->name('inscripciones.store');
    // Baja lógica (HU-19): conserva la fila y libera el cupo. El alcance por departamento lo aplica
    // InscripcionPolicy.
    Route::patch('inscripciones/{inscripcion}/baja', [InscripcionController::class, 'baja'])
        ->middleware('permission:inscripciones.baja')->name('inscripciones.baja');
    // Sprint 7 - constancia de acreditación en PDF (HU-27). Solo el propio alumno y una
    // inscripción aprobada.
    Route::get('inscripciones/{inscripcion}/constancia.pdf', [InscripcionController::class, 'descargarConstancia'])
        ->middleware('permission:inscripciones.ver')->name('inscripciones.constancia.pdf');

    // Sprint 7 - horario de una inscripción específica (HU-26). Solo el propio alumno, cualquier estado.
    Route::get('inscripciones/{inscripcion}/horario.pdf', [InscripcionController::class, 'descargarHorarioInscripcion'])
        ->middleware('permission:inscripciones.ver')->name('inscripciones.horario-inscripcion.pdf');

    // Test temporal de correo real (requiere .env con SMTP y auth)
    Route::get('test-email', function () {
        $inscripcion = Inscripcion::with([
            'alumno.usuario', 'grupo.actividad', 'grupo.instructor.usuario',
            'grupo.ubicacion', 'grupo.horarios.dia',
        ])->first();
        if (! $inscripcion) {
            return 'No hay inscripciones para probar';
        }
        Mail::to('em556494@gmail.com')
            ->send(new InscripcionConfirmada($inscripcion));

        return 'Correo de prueba enviado (revisa spam)';
    })->middleware('auth');
    Route::middleware('departamento.asignado')->group(function () {
        Route::patch('usuarios/{usuario}/estado', [UsuarioController::class, 'toggle'])->name('usuarios.toggle');
        Route::resource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'usuario']);

        Route::get('roles', [RolController::class, 'index'])
            ->middleware('permission:roles.ver')->name('roles.index');
        Route::put('roles/{role}', [RolController::class, 'update'])
            ->middleware('permission:roles.editar')->name('roles.update');

        // Sprint 2 · Catálogos base (administrador). Un permiso por acción.
        Route::resource('departamentos', DepartamentoController::class)
            ->except('show')->parameters(['departamentos' => 'departamento'])
            ->middlewareFor('index', 'permission:departamentos.ver')
            ->middlewareFor(['create', 'store'], 'permission:departamentos.crear')
            ->middlewareFor(['edit', 'update'], 'permission:departamentos.editar')
            ->middlewareFor('destroy', 'permission:departamentos.eliminar');

        Route::resource('carreras', CarreraController::class)
            ->except('show')->parameters(['carreras' => 'carrera'])
            ->middlewareFor('index', 'permission:carreras.ver')
            ->middlewareFor(['create', 'store'], 'permission:carreras.crear')
            ->middlewareFor(['edit', 'update'], 'permission:carreras.editar')
            ->middlewareFor('destroy', 'permission:carreras.eliminar');

        Route::resource('ubicaciones', UbicacionController::class)
            ->except('show')->parameters(['ubicaciones' => 'ubicacion'])
            ->middlewareFor('index', 'permission:ubicaciones.ver')
            ->middlewareFor(['create', 'store'], 'permission:ubicaciones.crear')
            ->middlewareFor(['edit', 'update'], 'permission:ubicaciones.editar')
            ->middlewareFor('destroy', 'permission:ubicaciones.eliminar');

        // Los semestres no se eliminan (integridad de datos): no hay ruta destroy.
        Route::resource('semestres', SemestreController::class)
            ->except('destroy')->parameters(['semestres' => 'semestre'])
            ->middlewareFor(['index', 'show'], 'permission:semestres.ver')
            ->middlewareFor(['create', 'store'], 'permission:semestres.crear')
            ->middlewareFor(['edit', 'update'], 'permission:semestres.editar');

        // Sprint 6 - reportes administrativos de solo lectura (HU-23).
        Route::middleware('permission:reportes.ver')->group(function () {
            Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
            Route::get('reportes/alumnos', [ReporteController::class, 'alumnos'])->name('reportes.alumnos');
            Route::get('reportes/inscripciones', [ReporteController::class, 'inscripciones'])->name('reportes.inscripciones');
            Route::get('reportes/accesos', [ReporteController::class, 'accesos'])->name('reportes.accesos');
        });

        // Sprint 3 · Actividades y grupos. El alcance por departamento (o por instructor) lo aplican
        // ActividadPolicy y GrupoPolicy; aquí solo se pide el permiso de la acción.
        Route::resource('actividades', ActividadController::class)
            ->except('show')->parameters(['actividades' => 'actividad'])
            ->middlewareFor('index', 'permission:actividades.ver')
            ->middlewareFor(['create', 'store'], 'permission:actividades.crear')
            ->middlewareFor(['edit', 'update'], 'permission:actividades.editar')
            ->middlewareFor('destroy', 'permission:actividades.eliminar');

        // Aviso de conflictos en vivo (JSON). Va antes del recurso para que "conflictos" no se lea como {grupo}.
        Route::post('grupos/conflictos', [HorarioController::class, 'verificar'])
            ->middleware('permission:grupos.crear|grupos.editar')->name('grupos.conflictos');

        // Sprint 7 - exportación de la lista de alumnos del grupo (HU-24).
        Route::get('grupos/{grupo}/alumnos.csv', [GrupoController::class, 'exportarAlumnos'])
            ->middleware('permission:calificaciones.ver')->name('grupos.alumnos.csv');

        // Sprint 7 - lista de asistencia imprimible (HU-25).
        Route::get('grupos/{grupo}/asistencia.pdf', [GrupoController::class, 'descargarAsistencia'])
            ->middleware('permission:calificaciones.ver')->name('grupos.asistencia.pdf');

        Route::resource('grupos', GrupoController::class)
            ->parameters(['grupos' => 'grupo'])
            ->middlewareFor(['index', 'show'], 'permission:grupos.ver')
            ->middlewareFor(['create', 'store'], 'permission:grupos.crear')
            ->middlewareFor(['edit', 'update'], 'permission:grupos.editar')
            ->middlewareFor('destroy', 'permission:grupos.eliminar');

        // Sprint 5 · Calificaciones (HU-20). El alcance (instructor del grupo o departamento
        // del coordinador) lo aplica InscripcionPolicy.
        Route::get('inscripciones/{inscripcion}/calificacion', [CalificacionController::class, 'edit'])
            ->middleware('permission:calificaciones.ver')->name('calificaciones.edit');
        Route::put('inscripciones/{inscripcion}/calificacion', [CalificacionController::class, 'update'])
            ->middleware('permission:calificaciones.editar')->name('calificaciones.update');
    });
});
