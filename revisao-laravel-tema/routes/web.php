<?php

use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', ['sistema' => 'Estacionamento do Campus', 'tema' => '08 — Estacionamento']);
})->name('inicio');

Route::view('/sobre', 'sobre', [
    'versao' => '2.0',
    'tarifaCarro' => 'R$ 5,00/h',
    'tarifaMoto' => 'R$ 3,00/h',
])->name('sobre');

Route::get('/status', fn () => [
    'sistema' => 'Estacionamento do Campus',
    'tema' => '08 — Estacionamento',
    'autor' => 'Luiz Henrique de Sousa Vieira',
    'versao' => '1.0',
])->name('status');

Route::view('/manutencao', 'manutencao', [], 503)->name('manutencao');
Route::redirect('/inicio', '/', 302)->name('atalho');
Route::permanentRedirect('/catalogo', '/veiculos');

Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate([
            'mensagem' => 'required|min:10',
        ], [
            'mensagem.required' => 'Preencha a mensagem.',
            'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);

        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');
Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')->name('veiculos.show');
Route::get('/veiculos/{indice}/simular/{quantidade?}', [VeiculoController::class, 'simular'])
    ->whereNumber('indice')
    ->where('quantidade', '[0-9]+(\.[0-9]+)?')
    ->name('veiculos.simular');

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));
