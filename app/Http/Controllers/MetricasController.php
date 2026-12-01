<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\User;
use Illuminate\Http\Request;

class MetricasController extends Controller
{
    public function __invoke(Request $request)
    {
        $metrics = [
            'app_up' => 1,
            'app_users_total' => User::count(),
            'app_actividades_total' => Actividad::count(),
            'app_grupos_total' => Grupo::count(),
            'app_inscripciones_total' => Inscripcion::count(),
        ];

        $lines = [];
        foreach ($metrics as $name => $value) {
            $lines[] = "# HELP {$name} Metric description";
            $lines[] = "# TYPE {$name} gauge";
            $lines[] = "{$name} {$value}";
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
        ]);
    }
}
