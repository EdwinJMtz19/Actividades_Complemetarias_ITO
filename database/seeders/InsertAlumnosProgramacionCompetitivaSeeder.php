<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\Instructor;
use App\Models\Semestre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InsertAlumnosProgramacionCompetitivaSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar alumnos de prueba anteriores
        $emails = User::where('email', 'like', 'alumno%@example.com')->pluck('id');
        if ($emails->isNotEmpty()) {
            Inscripcion::whereIn('id_alumno', Alumno::whereIn('id_alumno', $emails)->pluck('id_alumno'))->delete();
            Alumno::whereIn('id_alumno', $emails)->delete();
            User::whereIn('id', $emails)->delete();
        }

        // 1. Obtener la actividad
        $actividad = Actividad::where('nombre', 'like', '%programación competitiva%')->first();
        if (! $actividad) {
            $this->command->error('Actividad "programación competitiva" no encontrada.');

            return;
        }

        // 2. Obtener la instructora Laura Perez Ramirez
        $instructor = Instructor::whereHas('usuario', function ($q) {
            $q->where('nombre', 'Laura')
                ->where('apellido_paterno', 'Perez')
                ->where('apellido_materno', 'Ramirez');
        })->first();
        if (! $instructor) {
            $this->command->error('Instructora Laura Perez Ramirez no encontrada.');

            return;
        }

        // 3. Obtener el grupo de esa actividad e instructor (asumimos uno solo)
        $grupo = Grupo::where('id_actividad', $actividad->id_actividad)
            ->where('id_instructor', $instructor->id_instructor)
            ->first();
        if (! $grupo) {
            $this->command->error('Grupo no encontrado para esa actividad e instructor.');

            return;
        }

        // 4. Obtener una carrera (usar la primera o la que tenga la actividad)
        $carrera = $actividad->carreras->first();
        if (! $carrera) {
            $carrera = Carrera::first();
        }
        if (! $carrera) {
            $this->command->error('No hay carreras disponibles.');

            return;
        }

        // 5. Obtener semestre activo
        $semestre = Semestre::activo();
        if (! $semestre) {
            $this->command->error('No hay semestre activo.');

            return;
        }

        // 6. Crear 20 alumnos
        $password = Hash::make('Actividades2026');
        $contadorBase = Alumno::max('num_control') ?? 20000000;
        $creados = 0;

        for ($i = 1; $i <= 20; $i++) {
            $numControl = (string) ($contadorBase + $i);
            $email = "alumno{$numControl}@example.com";

            // Crear usuario
            $user = User::create([
                'nombre' => 'Alumno',
                'apellido_paterno' => 'Prueba',
                'apellido_materno' => $i,
                'email' => $email,
                'contrasena' => $password,
                'tipo_usuario' => 'alumno',
                'activo' => true,
            ]);
            $user->assignRole('alumno');

            // Crear alumno
            $alumno = Alumno::create([
                'id_alumno' => $user->id,
                'num_control' => $numControl,
                'id_carrera' => $carrera->id_carrera,
                'semestre_cursando' => 5,
                'creditos_acumulados' => 0,
            ]);

            // Inscribir en el grupo (si hay cupo)
            if ($grupo->cupo_ocupado < $grupo->cupo_maximo) {
                Inscripcion::create([
                    'id_alumno' => $alumno->id_alumno,
                    'id_grupo' => $grupo->id_grupo,
                    'fecha_inscripcion' => now(),
                    'estatus' => 'inscrito',
                ]);
                $grupo->increment('cupo_ocupado');
                $creados++;
            } else {
                $this->command->warn("Cupo lleno en el grupo, alumno {$numControl} no inscrito.");
            }
        }

        $this->command->info("Se crearon {$creados} alumnos inscritos en el grupo {$grupo->grupo} de {$actividad->nombre}.");
    }
}
