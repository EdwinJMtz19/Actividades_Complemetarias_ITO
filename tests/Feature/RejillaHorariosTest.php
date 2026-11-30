<?php

it('mantiene el estado seleccionado de la rejilla fuera de la capa components', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain(".mov-rejilla-slot[aria-pressed='true']");

    $inicio = strpos($css, '@layer components {');
    expect($inicio)->not->toBeFalse();

    $abre = strpos($css, '{', (int) $inicio);
    $profundidad = 0;
    $bloque = '';

    for ($i = $abre; $i < strlen($css); $i++) {
        $bloque .= $css[$i];

        if ($css[$i] === '{') {
            $profundidad++;
        }

        if ($css[$i] === '}') {
            $profundidad--;

            if ($profundidad === 0) {
                break;
            }
        }
    }

    expect($bloque)
        ->not->toContain(".mov-rejilla-slot[aria-pressed='true']")
        ->not->toContain('.mov-rejilla-slot:hover');
});

it('usa el azul del estado seleccionado en la leyenda de la rejilla', function () {
    $blade = file_get_contents(resource_path('views/grupos/_rejilla.blade.php'));

    expect($blade)->toContain('border-blue-700 bg-blue-700');
});
