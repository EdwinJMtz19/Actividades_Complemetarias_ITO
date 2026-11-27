<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Cambio de contraseña del propio usuario (HU-07): exige la contraseña actual y una nueva
 * confirmada, con los mismos requisitos que el alta de cuentas.
 */
class ActualizarContrasenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'contrasena_actual' => ['required', 'current_password'],
            'contrasena' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'contrasena_actual.current_password' => 'La contraseña actual no es correcta.',
            'contrasena.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ];
    }
}
