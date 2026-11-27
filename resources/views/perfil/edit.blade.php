<x-layouts.app titulo="Mi perfil">
    <h1 class="mb-1 text-2xl font-semibold">Mi perfil</h1>
    <p class="mb-6 text-sm text-slate-600">
        Actualiza tus datos de contacto y tu contraseña. Tu rol y tus datos académicos o laborales
        los administra el personal del ITO.
    </p>

    <div class="grid items-start gap-6 lg:grid-cols-2">
        <x-tarjeta-formulario titulo="Datos personales" :accion="route('perfil.update')" :volver="route('panel')" metodo="PUT" boton="Guardar cambios">
            <div class="grid gap-4 sm:grid-cols-3">
                <x-campo name="nombre" label="Nombre(s)" :value="$usuario->nombre" required />
                <x-campo name="apellido_paterno" label="Apellido paterno" :value="$usuario->apellido_paterno" required />
                <x-campo name="apellido_materno" label="Apellido materno" :value="$usuario->apellido_materno" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo name="email" label="Correo electrónico" type="email" :value="$usuario->email" required autocomplete="off" />
                <x-campo name="telefono" label="Teléfono" type="tel" :value="$usuario->telefono" />
            </div>

            <dl class="space-y-1 rounded-md bg-slate-50 px-4 py-3 text-sm text-slate-600">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Rol</dt>
                    <dd class="font-medium capitalize">{{ $usuario->getRoleNames()->first() }}</dd>
                </div>
                @if ($usuario->alumno)
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">No. de control</dt><dd>{{ $usuario->alumno->num_control }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Carrera</dt><dd>{{ $usuario->alumno->carrera?->nombre }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Semestre</dt><dd>{{ $usuario->alumno->semestre_cursando }}</dd></div>
                @endif
                @if ($usuario->instructor)
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Departamento</dt><dd>{{ $usuario->instructor->departamento?->nombre }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Especialidad</dt><dd>{{ $usuario->instructor->especialidad ?: '—' }}</dd></div>
                @endif
                @if ($usuario->coordinacion)
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Coordina</dt><dd>{{ $usuario->coordinacion->departamento?->nombre }}</dd></div>
                @endif
            </dl>
        </x-tarjeta-formulario>

        <x-tarjeta-formulario titulo="Cambiar contraseña" :accion="route('perfil.contrasena')" :volver="route('panel')" metodo="PUT" boton="Cambiar contraseña">
            <x-campo-contrasena name="contrasena_actual" label="Contraseña actual" required />
            <x-campo-contrasena name="contrasena" label="Nueva contraseña" required autocomplete="new-password"
                                ayuda="Mínimo 8 caracteres, con letras y números." />
            <x-campo-contrasena name="contrasena_confirmation" label="Confirmar nueva contraseña" required autocomplete="new-password" />
        </x-tarjeta-formulario>
    </div>
</x-layouts.app>
