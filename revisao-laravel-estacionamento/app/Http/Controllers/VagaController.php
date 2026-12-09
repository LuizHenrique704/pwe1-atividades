<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class VagaController extends Controller
{
    private function vagas(): array
    {
        return [
            1 => ['codigo' => 'A01', 'tipo' => 'Carro', 'local' => 'Entrada principal'],
            2 => ['codigo' => 'A02', 'tipo' => 'Carro', 'local' => 'Ao lado da biblioteca'],
            3 => ['codigo' => 'M01', 'tipo' => 'Moto', 'local' => 'Bloco de aulas'],
        ];
    }

    public function index()
    {
        return view('vagas.index', ['vagas' => $this->vagas()]);
    }

    public function show(string $vaga)
    {
        $dados = $this->vagas()[$vaga] ?? abort(404);

        return view('vagas.show', ['vaga' => $dados]);
    }
}
