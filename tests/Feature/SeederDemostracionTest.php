<?php

use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\CoordinadorDepartamento;
use App\Models\Departamento;
use App\Models\Grupo;
use App\Models\Horario;
use App\Models\Inscripcion;
use App\Models\Semestre;
use App\Models\User;
use App\Services\ServicioConflictos;
use Database\Seeders\DatosDemostracionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2026-11-26 10:00:00');
});

it('siembra coordinadores, instructores, alumnos, grupos e inscripciones', function () {
    $this->seed(DatosDemostracionSeeder::class);

    expect(Departamento::count())->toBe(5)
        ->and(CoordinadorDepartamento::count())->toBe(5);

    foreach (Departamento::all() as $departamento) {
        expect(CoordinadorDepartamento::where('id_departamento', $departamento->id_departamento)->count())->toBe(1);
    }

    $semestre = Semestre::activo();
    expect($semestre)->not->toBeNull();

    $grupos = Grupo::with(['horarios', 'actividad', 'instructor', 'ubicacion'])->get();

    expect($grupos->count())->toBe(12);

    foreach ($grupos as $grupo) {
        expect($grupo->id_semestre)->toBe($semestre->id_semestre)
            ->and($grupo->horarios->count())->toBe(2)
            ->and($grupo->instructor->id_departamento)->toBe($grupo->actividad->id_departamento)
            ->and($grupo->cupo_ocupado)->toBe(20)
            ->and($grupo->cupo_maximo)->toBeLessThanOrEqual($grupo->ubicacion->capacidad);

        $activas = Inscripcion::where('id_grupo', $grupo->id_grupo)
            ->whereIn('estatus', Inscripcion::ACTIVOS)
            ->count();

        expect($activas)->toBe(20);

        $conflictos = app(ServicioConflictos::class)->verificar(
            [
                'id_semestre' => $grupo->id_semestre,
                'id_instructor' => $grupo->id_instructor,
                'id_ubicacion' => $grupo->id_ubicacion,
                'modalidad' => $grupo->modalidad,
                'cupo_maximo' => $grupo->cupo_maximo,
                'estatus' => $grupo->estatus,
            ],
            $grupo->horarios->map(fn ($horario) => [
                'id_dia' => $horario->id_dia,
                'hora_inicio' => $horario->hora_inicio,
                'hora_fin' => $horario->hora_fin,
            ])->all(),
            $grupo->id_grupo,
        );

        expect($conflictos)->toBe([]);
    }

    expect(Alumno::count())->toBeGreaterThanOrEqual(240);

    foreach (Carrera::all() as $carrera) {
        expect(Alumno::where('id_carrera', $carrera->id_carrera)->count())->toBeGreaterThanOrEqual(24);
    }

    $conVariasActivas = Inscripcion::whereIn('estatus', Inscripcion::ACTIVOS)
        ->select('id_alumno')
        ->groupBy('id_alumno')
        ->havingRaw('COUNT(*) > 1')
        ->get();

    expect($conVariasActivas->count())->toBe(0);

    foreach (User::all() as $usuario) {
        expect(Hash::check('Actividades2026', $usuario->contrasena))->toBeTrue();
    }
});

it('es idempotente al ejecutarse dos veces', function () {
    $this->seed(DatosDemostracionSeeder::class);

    $conteos = [
        'usuarios' => User::count(),
        'alumnos' => Alumno::count(),
        'grupos' => Grupo::count(),
        'horarios' => Horario::count(),
        'inscripciones' => Inscripcion::count(),
    ];

    $this->seed(DatosDemostracionSeeder::class);

    expect(User::count())->toBe($conteos['usuarios'])
        ->and(Alumno::count())->toBe($conteos['alumnos'])
        ->and(Grupo::count())->toBe($conteos['grupos'])
        ->and(Horario::count())->toBe($conteos['horarios'])
        ->and(Inscripcion::count())->toBe($conteos['inscripciones']);
});
