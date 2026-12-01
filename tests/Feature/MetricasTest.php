<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('devuelve 200 y formato Prometheus', function () {
    $response = $this->get('/metrics');

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/plain; version=0.0.4; charset=utf-8')
        ->assertSee('app_up 1')
        ->assertSee('app_users_total')
        ->assertSee('app_actividades_total')
        ->assertSee('app_grupos_total')
        ->assertSee('app_inscripciones_total');
});

it('cuenta usuarios correctamente', function () {
    $response = $this->get('/metrics');
    $response->assertOk();
    $body = $response->getContent();
    preg_match('/app_users_total (\d+)/', $body, $matches);
    $initialCount = (int) ($matches[1] ?? 0);

    User::factory()->count(3)->create();

    $this->get('/metrics')
        ->assertOk()
        ->assertSee('app_users_total '.($initialCount + 3));
});
