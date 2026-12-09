<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\VagaController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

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

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

Route::controller(VeiculoController::class)
    ->prefix('veiculos')->name('veiculos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::permanentRedirect('/veiculos/novo', '/veiculos/create');

Route::resource('veiculos', VeiculoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['veiculos' => 'indice']);

Route::resource('vagas', VagaController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

Route::prefix('admin')->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));
