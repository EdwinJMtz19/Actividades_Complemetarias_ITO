<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Datos de contacto que el propio usuario puede actualizar (HU-07). El rol, el correo de
 * acceso se valida como único y los datos de perfil (carrera, departamento, etc.) no se
 * tocan aquí: los administra el personal del ITO.
 */
class ActualizarPerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $usuario = $this->user();

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('USUARIO', 'email')->ignore($usuario->id)],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];
    }
}
