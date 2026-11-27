<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Escenarios;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    Escenarios::base();
    $this->departamento = Escenarios::departamento('Sistemas');
    $this->admin = Escenarios::usuario('administrador');
    $this->coordinador = Escenarios::usuario('coordinador', $this->departamento);
    $this->instructor = Escenarios::usuario('instructor', $this->departamento);
    $this->alumno = Escenarios::usuario('alumno', null, [
        'nombre' => 'Ana', 'apellido_paterno' => 'López', 'email' => 'ana@ito.test',
    ]);
});

it('manda al login a los invitados', function () {
    $this->get(route('perfil.edit'))->assertRedirect('/login');
});

it('muestra el perfil al usuario autenticado de cualquier rol', function () {
    foreach ([$this->admin, $this->coordinador, $this->instructor, $this->alumno] as $usuario) {
        $this->actingAs($usuario)->get(route('perfil.edit'))
            ->assertOk()
            ->assertSee('Mi perfil')
            ->assertSee($usuario->email);
    }
});

it('muestra el enlace al perfil en la navegación', function () {
    $this->actingAs($this->alumno)->get(route('panel'))
        ->assertOk()
        ->assertSee(route('perfil.edit'), false);
});

it('actualiza los datos de contacto del propio usuario', function () {
    $this->actingAs($this->alumno)->put(route('perfil.update'), [
        'nombre' => 'Ana María',
        'apellido_paterno' => 'López',
        'apellido_materno' => 'Collier',
        'email' => 'ana.nueva@ito.test',
        'telefono' => '9511234567',
    ])->assertRedirect(route('perfil.edit'))->assertSessionHas('exito');

    $this->alumno->refresh();
    expect($this->alumno->nombre)->toBe('Ana María')
        ->and($this->alumno->email)->toBe('ana.nueva@ito.test')
        ->and($this->alumno->telefono)->toBe('9511234567');
});

it('no permite usar el correo de otra cuenta', function () {
    $this->actingAs($this->alumno)->put(route('perfil.update'), [
        'nombre' => 'Ana',
        'apellido_paterno' => 'López',
        'email' => $this->instructor->email,
    ])->assertSessionHasErrors('email');

    expect($this->alumno->fresh()->email)->not->toBe($this->instructor->email);
});

it('no cambia el rol ni los datos de perfil desde el perfil propio', function () {
    $numControl = $this->alumno->alumno->num_control;

    $this->actingAs($this->alumno)->put(route('perfil.update'), [
        'nombre' => 'Ana',
        'apellido_paterno' => 'López',
        'email' => $this->alumno->email,
        'rol' => 'administrador',
        'num_control' => '99999999',
    ])->assertRedirect();

    $this->alumno->refresh();
    expect($this->alumno->getRoleNames()->all())->toBe(['alumno'])
        ->and($this->alumno->alumno->num_control)->toBe($numControl);
});

it('cambia la contraseña cuando la actual es correcta', function () {
    $hashAntes = $this->alumno->contrasena;

    $this->actingAs($this->alumno)->put(route('perfil.contrasena'), [
        'contrasena_actual' => Escenarios::CONTRASENA,
        'contrasena' => 'NuevaClave2026',
        'contrasena_confirmation' => 'NuevaClave2026',
    ])->assertRedirect(route('perfil.edit'))->assertSessionHas('exito');

    expect($this->alumno->fresh()->contrasena)->not->toBe($hashAntes);
});

it('no cambia la contraseña si la actual es incorrecta', function () {
    $hashAntes = $this->alumno->contrasena;

    $this->actingAs($this->alumno)->put(route('perfil.contrasena'), [
        'contrasena_actual' => 'incorrecta',
        'contrasena' => 'NuevaClave2026',
        'contrasena_confirmation' => 'NuevaClave2026',
    ])->assertSessionHasErrors('contrasena_actual');

    expect($this->alumno->fresh()->contrasena)->toBe($hashAntes);
});

it('valida la confirmación y la fortaleza de la nueva contraseña', function () {
    $this->actingAs($this->alumno)->put(route('perfil.contrasena'), [
        'contrasena_actual' => Escenarios::CONTRASENA,
        'contrasena' => 'abc',
        'contrasena_confirmation' => 'otra',
    ])->assertSessionHasErrors('contrasena');
});
