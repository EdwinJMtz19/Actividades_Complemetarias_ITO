<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\CoordinadorDepartamento;
use App\Models\Departamento;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\Instructor;
use App\Models\Semestre;
use App\Models\Ubicacion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Datos de demostración para la base de Railway: un coordinador por departamento, instructores,
 * alumnos, grupos con horarios e inscripciones. Reutiliza los catálogos y las cuentas de los demás
 * seeders y es idempotente: ejecutarlo varias veces no duplica registros.
 *
 * Todos los usuarios usan la contraseña «Actividades2026».
 */
class DatosDemostracionSeeder extends Seeder
{
    private const CONTRASENA = 'Actividades2026';

    private const ALUMNOS_POR_CARRERA = 24;

    private const CUPO_MINIMO = 10;

    private const CUPO_MAXIMO = 25;

    /** @var array<string, array{nombre: string, paterno: string, materno: string}> */
    private const COORDINADORES = [
        'Sistemas y Computación' => ['nombre' => 'Carlos', 'paterno' => 'Hernández', 'materno' => 'Gómez'],
        'Ciencias Básicas' => ['nombre' => 'Rosa', 'paterno' => 'Jiménez', 'materno' => 'Cruz'],
        'Ciencias Económico Administrativas' => ['nombre' => 'Miguel', 'paterno' => 'Sánchez', 'materno' => 'López'],
        'Cultura Física' => ['nombre' => 'Daniela', 'paterno' => 'Ramírez', 'materno' => 'Torres'],
        'Ingeniería Eléctrica y Electrónica' => ['nombre' => 'Jorge', 'paterno' => 'Morales', 'materno' => 'Vargas'],
    ];

    /** @var array<string, string> */
    private const CORREOS_COORDINADORES = [
        'Sistemas y Computación' => 'coordinador@gmail.com',
        'Ciencias Básicas' => 'coord.cbasicas@ito.mx',
        'Ciencias Económico Administrativas' => 'coord.eco@ito.mx',
        'Cultura Física' => 'coord.cfisica@ito.mx',
        'Ingeniería Eléctrica y Electrónica' => 'coord.electrica@ito.mx',
    ];

    /** @var array<string, array{departamento: string, especialidad: string, nombre: string, paterno: string, materno: string}> */
    private const INSTRUCTORES = [
        'instructor@gmail.com' => ['departamento' => 'Sistemas y Computación', 'especialidad' => 'Programación', 'nombre' => 'Laura', 'paterno' => 'Pérez', 'materno' => 'Ramírez'],
        'instructor.sistemas2@ito.mx' => ['departamento' => 'Sistemas y Computación', 'especialidad' => 'Bases de datos', 'nombre' => 'Héctor', 'paterno' => 'Gutiérrez', 'materno' => 'Núñez'],
        'instructor.cbasicas1@ito.mx' => ['departamento' => 'Ciencias Básicas', 'especialidad' => 'Matemáticas', 'nombre' => 'Patricia', 'paterno' => 'Flores', 'materno' => 'Mendoza'],
        'instructor.cbasicas2@ito.mx' => ['departamento' => 'Ciencias Básicas', 'especialidad' => 'Física', 'nombre' => 'Ricardo', 'paterno' => 'Ortiz', 'materno' => 'Silva'],
        'instructor.cfisica1@ito.mx' => ['departamento' => 'Cultura Física', 'especialidad' => 'Fútbol', 'nombre' => 'Sergio', 'paterno' => 'Rojas', 'materno' => 'Castro'],
        'instructor.cfisica2@ito.mx' => ['departamento' => 'Cultura Física', 'especialidad' => 'Fútbol', 'nombre' => 'Gabriela', 'paterno' => 'Núñez', 'materno' => 'Ríos'],
        'instructor.cfisica3@ito.mx' => ['departamento' => 'Cultura Física', 'especialidad' => 'Básquetbol', 'nombre' => 'Andrés', 'paterno' => 'Herrera', 'materno' => 'Ponce'],
        'instructor.cfisica4@ito.mx' => ['departamento' => 'Cultura Física', 'especialidad' => 'Básquetbol', 'nombre' => 'Mónica', 'paterno' => 'Aguilar', 'materno' => 'Cervantes'],
        'instructor.eco1@ito.mx' => ['departamento' => 'Ciencias Económico Administrativas', 'especialidad' => 'Emprendimiento', 'nombre' => 'Fernando', 'paterno' => 'Castillo', 'materno' => 'Reyes'],
        'instructor.eco2@ito.mx' => ['departamento' => 'Ciencias Económico Administrativas', 'especialidad' => 'Mercadotecnia', 'nombre' => 'Alejandra', 'paterno' => 'Vega', 'materno' => 'Salinas'],
        'instructor.electrica1@ito.mx' => ['departamento' => 'Ingeniería Eléctrica y Electrónica', 'especialidad' => 'Robótica', 'nombre' => 'Emilio', 'paterno' => 'Navarro', 'materno' => 'Domínguez'],
        'instructor.electrica2@ito.mx' => ['departamento' => 'Ingeniería Eléctrica y Electrónica', 'especialidad' => 'Electrónica', 'nombre' => 'Valeria', 'paterno' => 'Cortés', 'materno' => 'Ibáñez'],
    ];

    /**
     * @var list<array{actividad: string, grupo: string, instructor: string, ubicacion: string, horarios: list<array{0: int, 1: string, 2: string}>}>
     */
    private const GRUPOS = [
        ['actividad' => 'Fútbol soccer', 'grupo' => 'A', 'instructor' => 'instructor.cfisica1@ito.mx', 'ubicacion' => 'Cancha de Usos Múltiples', 'horarios' => [[1, '10:00', '12:00'], [3, '10:00', '12:00']]],
        ['actividad' => 'Fútbol soccer', 'grupo' => 'B', 'instructor' => 'instructor.cfisica2@ito.mx', 'ubicacion' => 'Cancha de Usos Múltiples', 'horarios' => [[2, '10:00', '12:00'], [4, '10:00', '12:00']]],
        ['actividad' => 'Básquetbol', 'grupo' => 'A', 'instructor' => 'instructor.cfisica3@ito.mx', 'ubicacion' => 'Gimnasio', 'horarios' => [[1, '10:00', '12:00'], [3, '10:00', '12:00']]],
        ['actividad' => 'Básquetbol', 'grupo' => 'B', 'instructor' => 'instructor.cfisica4@ito.mx', 'ubicacion' => 'Gimnasio', 'horarios' => [[2, '10:00', '12:00'], [4, '10:00', '12:00']]],
        ['actividad' => 'Ajedrez', 'grupo' => 'A', 'instructor' => 'instructor.cbasicas1@ito.mx', 'ubicacion' => 'Aula A-101', 'horarios' => [[1, '10:00', '12:00'], [3, '10:00', '12:00']]],
        ['actividad' => 'Ajedrez', 'grupo' => 'B', 'instructor' => 'instructor.cbasicas2@ito.mx', 'ubicacion' => 'Aula A-101', 'horarios' => [[2, '10:00', '12:00'], [4, '10:00', '12:00']]],
        ['actividad' => 'Programación competitiva', 'grupo' => 'A', 'instructor' => 'instructor@gmail.com', 'ubicacion' => 'Aula B-201', 'horarios' => [[1, '10:00', '12:00'], [3, '10:00', '12:00']]],
        ['actividad' => 'Programación competitiva', 'grupo' => 'B', 'instructor' => 'instructor.sistemas2@ito.mx', 'ubicacion' => 'Aula B-201', 'horarios' => [[2, '10:00', '12:00'], [4, '10:00', '12:00']]],
        ['actividad' => 'Emprendimiento', 'grupo' => 'A', 'instructor' => 'instructor.eco1@ito.mx', 'ubicacion' => 'Auditorio Central', 'horarios' => [[1, '10:00', '12:00'], [3, '10:00', '12:00']]],
        ['actividad' => 'Emprendimiento', 'grupo' => 'B', 'instructor' => 'instructor.eco2@ito.mx', 'ubicacion' => 'Auditorio Central', 'horarios' => [[2, '10:00', '12:00'], [4, '10:00', '12:00']]],
        ['actividad' => 'Robótica', 'grupo' => 'A', 'instructor' => 'instructor.electrica1@ito.mx', 'ubicacion' => 'Aula A-101', 'horarios' => [[1, '16:00', '18:00'], [3, '16:00', '18:00']]],
        ['actividad' => 'Robótica', 'grupo' => 'B', 'instructor' => 'instructor.electrica2@ito.mx', 'ubicacion' => 'Aula B-201', 'horarios' => [[1, '16:00', '18:00'], [3, '16:00', '18:00']]],
    ];

    /** @var array<string, string> carrera => sufijo de correo */
    private const CARRERAS = [
        'Ingeniería en Sistemas Computacionales' => 'isc',
        'Ingeniería en Gestión Empresarial' => 'ige',
        'Ingeniería Civil' => 'iciv',
        'Ingeniería Industrial' => 'iind',
        'Ingeniería Mecánica' => 'imec',
        'Ingeniería Electrónica' => 'iele',
        'Ingeniería Eléctrica' => 'ielectric',
        'Ingeniería Química' => 'iquim',
        'Licenciatura en Administración' => 'ladmin',
        'Licenciatura en Contaduría' => 'lcont',
    ];

    private const NOMBRES = [
        'Ana', 'Luis', 'María', 'Jorge', 'Fernanda', 'Diego', 'Sofía', 'Emiliano',
        'Valeria', 'Mateo', 'Camila', 'Sebastián', 'Ximena', 'Alejandro', 'Renata',
        'Daniel', 'Regina', 'Iván', 'Paola', 'Hugo', 'Natalia', 'Óscar', 'Mariana', 'Raúl',
    ];

    private const PATERNOS = [
        'García', 'Martínez', 'López', 'Hernández', 'Pérez', 'Gómez', 'Sánchez', 'Ramírez',
        'Flores', 'Cruz', 'Rojas', 'Mendoza', 'Morales', 'Ortiz', 'Castillo', 'Vega',
        'Navarro', 'Cortés', 'Ríos', 'Silva', 'Aguilar', 'Herrera', 'Núñez', 'Cervantes',
    ];

    private const MATERNOS = [
        'Ruiz', 'Díaz', 'Torres', 'Vargas', 'Castro', 'Reyes', 'Salinas', 'Domínguez',
        'Ibáñez', 'Ponce', 'Gutiérrez', 'Jiménez', 'Soto', 'Pineda', 'Carrillo', 'Molina',
        'Suárez', 'Cordero', 'Montes', 'Palacios', 'Acosta', 'Bravo', 'Serrano', 'Cano',
    ];

    public function run(): void
    {
        $this->call([
            RolesYPermisosSeeder::class,
            CatalogosBaseSeeder::class,
            DiasSemanaSeeder::class,
            ActividadesBaseSeeder::class,
            UsuariosPruebaSeeder::class,
        ]);

        $semestre = $this->semestreVigente();
        $this->asignarActividadesAlSemestre($semestre);

        $departamentos = Departamento::orderBy('id_departamento')->get();
        $this->crearCoordinadores($departamentos);
        $this->crearInstructores($departamentos);

        $grupos = $this->crearGrupos($semestre);
        $alumnos = $this->crearAlumnos($semestre);
        $this->crearInscripciones($grupos, $alumnos);
        $this->recalcularCupos($grupos);

        $this->command?->info(sprintf(
            'Datos de demostración listos: %d coordinadores, %d instructores, %d grupos, %d alumnos y %d inscripciones.',
            CoordinadorDepartamento::count(),
            Instructor::count(),
            Grupo::count(),
            Alumno::count(),
            Inscripcion::count(),
        ));
    }

    /** El periodo activo o el que corresponde a la fecha de ejecución, con la ventana de inscripción abierta. */
    private function semestreVigente(): Semestre
    {
        $semestre = Semestre::activo();

        if ($semestre === null) {
            [$anio, $periodo, $inicio, $fin] = $this->periodoActual();

            $semestre = Semestre::updateOrCreate(
                ['año' => $anio, 'periodo' => $periodo],
                [
                    'fecha_inicio' => $inicio->toDateString(),
                    'fecha_fin' => $fin->toDateString(),
                    'fecha_inicio_inscripciones' => $inicio->toDateString(),
                    'hora_inicio_inscripciones' => '08:00',
                    'fecha_fin_inscripciones' => $fin->toDateString(),
                    'hora_fin_inscripciones' => '20:00',
                    'status' => Semestre::ACTIVO,
                ],
            );
        }

        $this->abrirVentanaInscripcion($semestre);

        return $semestre->fresh();
    }

    /**
     * Periodo escolar que contiene la fecha de hoy (o el siguiente, si hoy cae entre periodos).
     *
     * @return array{0: int, 1: int, 2: Carbon, 3: Carbon}
     */
    private function periodoActual(): array
    {
        $hoy = now();
        $anio = (int) $hoy->year;

        if ($hoy->month === 1) {
            return [$anio, 1, Carbon::create($anio, 2, 1), Carbon::create($anio, 6, 15)];
        }

        if ($hoy->month >= 2 && $hoy->month <= 6) {
            return [$anio, 1, Carbon::create($anio, 2, 1), Carbon::create($anio, 6, 15)];
        }

        if ($hoy->month === 7) {
            return [$anio, 2, Carbon::create($anio, 8, 1), Carbon::create($anio, 12, 15)];
        }

        if ($hoy->gt(Carbon::create($anio, 12, 15))) {
            return [$anio + 1, 1, Carbon::create($anio + 1, 2, 1), Carbon::create($anio + 1, 6, 15)];
        }

        return [$anio, 2, Carbon::create($anio, 8, 1), Carbon::create($anio, 12, 15)];
    }

    /** Ventana de inscripción de 5 días alrededor de hoy, dentro de las fechas del semestre. */
    private function abrirVentanaInscripcion(Semestre $semestre): void
    {
        $inicio = now()->startOfDay()->subDays(2);
        $fin = $inicio->copy()->addDays(4);

        if ($inicio->lt($semestre->fecha_inicio)) {
            $inicio = $semestre->fecha_inicio->copy()->startOfDay();
            $fin = $inicio->copy()->addDays(4);
        }

        if ($fin->gt($semestre->fecha_fin)) {
            $fin = $semestre->fecha_fin->copy()->startOfDay();
            $inicio = $fin->copy()->subDays(4);
        }

        $semestre->update([
            'fecha_inicio_inscripciones' => $inicio->toDateString(),
            'fecha_fin_inscripciones' => $fin->toDateString(),
            'hora_inicio_inscripciones' => '08:00',
            'hora_fin_inscripciones' => '20:00',
            'status' => Semestre::ACTIVO,
        ]);
    }

    private function asignarActividadesAlSemestre(Semestre $semestre): void
    {
        Actividad::whereNull('id_semestre')->update(['id_semestre' => $semestre->id_semestre]);
    }

    private function crearCoordinadores($departamentos): void
    {
        foreach ($departamentos as $departamento) {
            if (CoordinadorDepartamento::where('id_departamento', $departamento->id_departamento)->exists()) {
                continue;
            }

            $datos = self::COORDINADORES[$departamento->nombre] ?? [
                'nombre' => 'Coordinador', 'paterno' => $departamento->nombre, 'materno' => '',
            ];
            $correo = self::CORREOS_COORDINADORES[$departamento->nombre] ?? 'coord.'.$departamento->id_departamento.'@ito.mx';

            $usuario = $this->usuario($correo, 'coordinador', $datos['nombre'], $datos['paterno'], $datos['materno']);

            CoordinadorDepartamento::firstOrCreate(
                ['id_usuario' => $usuario->id],
                ['id_departamento' => $departamento->id_departamento],
            );
        }
    }

    private function crearInstructores($departamentos): void
    {
        $porNombre = $departamentos->keyBy('nombre');

        foreach (self::INSTRUCTORES as $correo => $datos) {
            $departamento = $porNombre->get($datos['departamento']);

            if ($departamento === null) {
                continue;
            }

            $usuario = $this->usuario($correo, 'instructor', $datos['nombre'], $datos['paterno'], $datos['materno']);

            Instructor::firstOrCreate(
                ['id_instructor' => $usuario->id],
                [
                    'id_departamento' => $departamento->id_departamento,
                    'especialidad' => $datos['especialidad'],
                ],
            );
        }
    }

    /**
     * @return list<Grupo>
     */
    private function crearGrupos(Semestre $semestre): array
    {
        $inicio = $semestre->fecha_inicio->copy()->addWeek();
        $fin = $semestre->fecha_fin->copy()->subWeek();
        $grupos = [];

        foreach (self::GRUPOS as $definicion) {
            $actividad = Actividad::where('nombre', $definicion['actividad'])->firstOrFail();
            $instructor = User::where('email', $definicion['instructor'])->firstOrFail()->instructor()->firstOrFail();
            $ubicacion = Ubicacion::where('espacio', $definicion['ubicacion'])->firstOrFail();

            $grupo = Grupo::firstOrCreate(
                ['id_actividad' => $actividad->id_actividad, 'grupo' => $definicion['grupo']],
                [
                    'id_semestre' => $semestre->id_semestre,
                    'id_instructor' => $instructor->id_instructor,
                    'id_ubicacion' => $ubicacion->id_ubicacion,
                    'cupo_minimo' => self::CUPO_MINIMO,
                    'cupo_maximo' => self::CUPO_MAXIMO,
                    'modalidad' => 'presencial',
                    'estatus' => 'abierta',
                    'fecha_inicio' => $inicio->toDateString(),
                    'fecha_fin' => $fin->toDateString(),
                ],
            );

            if ($grupo->horarios()->count() === 0) {
                foreach ($definicion['horarios'] as [$dia, $horaInicio, $horaFin]) {
                    $grupo->horarios()->create([
                        'id_dia' => $dia,
                        'hora_inicio' => $horaInicio.':00',
                        'hora_fin' => $horaFin.':00',
                    ]);
                }
            }

            $grupos[] = $grupo;
        }

        return $grupos;
    }

    /**
     * @return list<Alumno>
     */
    private function crearAlumnos(Semestre $semestre): array
    {
        $alumnos = [];
        $secuencia = 0;

        foreach (self::CARRERAS as $nombreCarrera => $sufijo) {
            $carrera = Carrera::where('nombre', $nombreCarrera)->firstOrFail();

            for ($indice = 0; $indice < self::ALUMNOS_POR_CARRERA; $indice++) {
                $secuencia++;

                $correo = sprintf('alumno.%s%02d@ito.mx', $sufijo, $indice + 1);
                $numControl = sprintf('%d%05d', $semestre->año, $secuencia);

                $usuario = $this->usuario(
                    $correo,
                    'alumno',
                    self::NOMBRES[$indice % count(self::NOMBRES)],
                    self::PATERNOS[$indice % count(self::PATERNOS)],
                    self::MATERNOS[$indice % count(self::MATERNOS)],
                );

                $alumnos[] = Alumno::firstOrCreate(
                    ['id_alumno' => $usuario->id],
                    [
                        'num_control' => $numControl,
                        'id_carrera' => $carrera->id_carrera,
                        'semestre_cursando' => ($indice % 9) + 1,
                        'creditos_acumulados' => 0,
                    ],
                );
            }
        }

        return $alumnos;
    }

    /**
     * Reparte los alumnos entre los grupos: 20 por grupo, mezclando carreras.
     *
     * @param  list<Grupo>  $grupos
     * @param  list<Alumno>  $alumnos
     */
    private function crearInscripciones(array $grupos, array $alumnos): void
    {
        $totalGrupos = count($grupos);

        foreach ($alumnos as $indice => $alumno) {
            $grupo = $grupos[$indice % $totalGrupos];

            $tieneActiva = Inscripcion::where('id_alumno', $alumno->id_alumno)
                ->whereIn('estatus', Inscripcion::ACTIVOS)
                ->exists();

            if ($tieneActiva) {
                continue;
            }

            Inscripcion::create([
                'id_alumno' => $alumno->id_alumno,
                'id_grupo' => $grupo->id_grupo,
                'fecha_inscripcion' => now(),
                'estatus' => 'inscrito',
            ]);
        }
    }

    /**
     * @param  list<Grupo>  $grupos
     */
    private function recalcularCupos(array $grupos): void
    {
        foreach ($grupos as $grupo) {
            $ocupados = Inscripcion::where('id_grupo', $grupo->id_grupo)
                ->whereIn('estatus', Inscripcion::ACTIVOS)
                ->count();

            Grupo::where('id_grupo', $grupo->id_grupo)->update(['cupo_ocupado' => $ocupados]);
        }
    }

    private function usuario(string $correo, string $rol, string $nombre, string $paterno, string $materno): User
    {
        $usuario = User::firstOrCreate(
            ['email' => $correo],
            [
                'nombre' => $nombre,
                'apellido_paterno' => $paterno,
                'apellido_materno' => $materno,
                'contrasena' => self::CONTRASENA,
                'tipo_usuario' => User::TIPO_POR_ROL[$rol],
                'activo' => true,
            ],
        );

        if (! $usuario->activo) {
            $usuario->update(['activo' => true]);
        }

        if (! $usuario->hasRole($rol)) {
            $usuario->assignRole($rol);
        }

        return $usuario;
    }
}
