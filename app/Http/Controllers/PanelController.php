<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Departamento;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\Instructor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function __invoke(Request $request): View
    {
        $usuario = $request->user()->load(['alumno.carrera', 'instructor.departamento', 'coordinacion.departamento']);

        $dashboard = match (true) {
            $usuario->esAdministrador() || $usuario->esCoordinador() => $this->dashboardDepartamento($usuario),
            $usuario->hasRole('instructor') => $this->dashboardInstructor($usuario),
            default => null,
        };

        return view('panel', [
            'usuario' => $usuario,
            'rol' => $usuario->getRoleNames()->first(),
            'dashboard' => $dashboard,
        ]);
    }

    /**
     * Resumen del departamento para el coordinador (HU-22). El administrador,
     * que no tiene un departamento propio, ve el resumen de todos. Si un
     * coordinador no tiene departamento asignado, no hay dashboard.
     *
     * @return array<string, mixed>|null
     */
    private function dashboardDepartamento(User $usuario): ?array
    {
        if (! $usuario->can('dashboard.ver')) {
            return null;
        }

        $departamentoId = $usuario->ambitoDepartamento();
        $esAdministrador = $usuario->esAdministrador();

        if (! $esAdministrador && $departamentoId === null) {
            return null;
        }

        $grupos = Grupo::query()
            ->when($departamentoId !== null, fn ($q) => $q->whereHas(
                'actividad',
                fn ($actividad) => $actividad->where('id_departamento', $departamentoId)
            ));

        $inscripciones = Inscripcion::query()
            ->when($departamentoId !== null, fn ($q) => $q->whereHas(
                'grupo.actividad',
                fn ($actividad) => $actividad->where('id_departamento', $departamentoId)
            ));

        $activas = (clone $inscripciones)->whereIn('estatus', Inscripcion::ACTIVOS);

        return [
            'departamento' => $departamentoId === null ? null : Departamento::find($departamentoId),
            'titulo' => $esAdministrador ? 'Dashboard general' : 'Dashboard del departamento',
            'subtitulo' => $esAdministrador ? 'Todos los departamentos' : null,
            'totalActividades' => Actividad::query()
                ->when($departamentoId !== null, fn ($q) => $q->where('id_departamento', $departamentoId))
                ->count(),
            'totalGrupos' => (clone $grupos)->count(),
            'gruposSinInstructor' => (clone $grupos)->whereNull('id_instructor')->count(),
            'totalInstructores' => Instructor::query()
                ->when($departamentoId !== null, fn ($q) => $q->where('id_departamento', $departamentoId))
                ->count(),
            'totalAlumnos' => (clone $activas)->distinct()->count('id_alumno'),
            'totalInscripcionesActivas' => (clone $activas)->count(),
            'aprobados' => (clone $inscripciones)->where('estatus', 'aprobado')->count(),
            'reprobados' => (clone $inscripciones)->where('estatus', 'reprobado')->count(),
            'gruposRecientes' => (clone $grupos)
                ->with(['actividad', 'instructor.usuario', 'semestre', 'horarios.dia'])
                ->orderByDesc('id_grupo')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Dashboard para instructor: sus grupos, alumnos y métricas básicas.
     *
     * @return array<string, mixed>|null
     */
    private function dashboardInstructor(User $usuario): ?array
    {
        if (! $usuario->can('dashboard.ver') || ! $usuario->instructor) {
            return null;
        }

        $instructorId = $usuario->instructor->id_instructor;

        $grupos = Grupo::query()
            ->where('id_instructor', $instructorId)
            ->with(['actividad', 'semestre', 'horarios.dia']);

        $inscripciones = Inscripcion::query()
            ->whereHas('grupo', fn ($q) => $q->where('id_instructor', $instructorId))
            ->with(['alumno.usuario', 'alumno.carrera', 'calificacion']);

        $activas = (clone $inscripciones)->whereIn('estatus', Inscripcion::ACTIVOS);

        return [
            'tipo' => 'instructor',
            'titulo' => 'Mi dashboard',
            'subtitulo' => $usuario->instructor->departamento?->nombre,
            'totalGrupos' => (clone $grupos)->count(),
            'totalAlumnos' => (clone $activas)->distinct()->count('id_alumno'),
            'totalInscripcionesActivas' => (clone $activas)->count(),
            'aprobados' => (clone $inscripciones)->where('estatus', 'aprobado')->count(),
            'reprobados' => (clone $inscripciones)->where('estatus', 'reprobado')->count(),
            'misGrupos' => (clone $grupos)
                ->with(['actividad', 'semestre', 'horarios.dia'])
                ->orderByDesc('id_grupo')
                ->get(),
        ];
    }
}
