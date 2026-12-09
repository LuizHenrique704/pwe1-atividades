<?php

use App\Domain\Estacionamento\Carro;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', ['sistema' => 'Estacionamento do Campus', 'tema' => '08 — Estacionamento']);
})->name('inicio');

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

// --- Tarefa 03 ---
Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503)->name('manutencao');
Route::redirect('/inicio', '/', 302)->name('atalho');
Route::permanentRedirect('/frota', '/veiculos');

// --- Tarefa 04 ---
Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate(['mensagem' => 'required|min:10']);

        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

// --- Rotas de veículos (serão agrupadas na Tarefa 06) ---
Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');
Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')->name('veiculos.show');

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));
