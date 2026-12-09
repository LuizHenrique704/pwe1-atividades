<?php

use App\Domain\Estacionamento\Carro;
use App\Http\Controllers\VeiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', ['sistema' => 'Estacionamento do Campus', 'tema' => '08 — Estacionamento']);
})->name('inicio');

Route::get('/sobre', fn () => response('Cadastro de veículos e cálculo de tarifas.', 200)
    ->header('Content-Type', 'text/plain; charset=UTF-8'))->name('sobre');

Route::get('/status', fn () => [
    'sistema' => 'Estacionamento do Campus',
    'tema' => '08 — Estacionamento',
    'autor' => 'Luiz Henrique de Sousa Vieira',
    'versao' => '1.0',
])->name('status');

Route::get('/simular/{quantidade}', function (string $quantidade) {
    $horas = filter_var(ltrim($quantidade, '0') ?: '0', FILTER_VALIDATE_INT);
    abort_if($horas === false || $horas < 1, 422, 'Informe uma quantidade positiva de horas.');
    $carro = new Carro('ABC1D23', 'Uno');
    $valor = number_format($carro->calcularValor($horas), 2, ',', '.');

    return response("{$horas} h com o Uno custam R$ {$valor}.")
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->whereNumber('quantidade')->name('simular');

Route::get('/manutencao', fn () => response('Sistema em manutenção', 503)
    ->header('Content-Type', 'text/plain; charset=UTF-8'))->name('manutencao');
Route::redirect('/inicio', '/', 302)->name('atalho');

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');
Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')->name('veiculos.show');

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));
