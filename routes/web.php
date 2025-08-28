<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

// Rota para cálculo do IMC
Route::get('/imc/{peso}/{altura}', function ($peso, $altura) {
    $imc = $peso / ($altura * $altura);

    return view('imc', [  
        'peso'   => $peso,
        'altura' => $altura,
        'imc'    => number_format($imc, 2, ',', '.')
    ]);
})->where([
    'peso'   => '[0-9]+(\.[0-9]+)?',
    'altura' => '[0-9]+(\.[0-9]+)?'
]);

// Rota para tabuada
Route::get('/tabuada/{n}', function ($n) {
    return view('tabuada', ['n' => $n]);  
})->where('n', '[0-9]+');
//home
Route::get('/', function () {
    return view('home');
});

