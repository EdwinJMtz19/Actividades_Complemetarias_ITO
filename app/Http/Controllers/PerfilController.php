<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarContrasenaRequest;
use App\Http\Requests\ActualizarPerfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Perfil del propio usuario (HU-07). Cada persona actualiza sus datos de contacto y su
 * contraseña; el rol y los datos académicos o laborales los administra el personal del ITO.
 */
class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        $usuario = $request->user()->load([
            'roles', 'alumno.carrera', 'instructor.departamento', 'coordinacion.departamento',
        ]);

        return view('perfil.edit', ['usuario' => $usuario]);
    }

    public function update(ActualizarPerfilRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('perfil.edit')->with('exito', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(ActualizarContrasenaRequest $request): RedirectResponse
    {
        $request->user()->update(['contrasena' => $request->validated('contrasena')]);

        return redirect()->route('perfil.edit')->with('exito', 'Contraseña actualizada correctamente.');
    }
}
