<?php

namespace App\Http\Controllers;

class VagaController extends Controller
{
    private function vagas(): array
    {
        return [
            1 => ['codigo' => 'A-01', 'setor' => 'Bloco A (Coberta)', 'tipo' => 'Carro', 'status' => 'Livre'],
            2 => ['codigo' => 'B-04', 'setor' => 'Bloco B (Motos)', 'tipo' => 'Moto', 'status' => 'Ocupada'],
            3 => ['codigo' => 'C-02', 'setor' => 'Entrada Principal', 'tipo' => 'Preferencial', 'status' => 'Livre'],
        ];
    }

    public function index()
    {
        return view('vagas.index', ['vagas' => $this->vagas()]);
    }

    public function show(string $vaga)
    {
        $vagas = $this->vagas();

        if (! isset($vagas[$vaga])) {
            abort(404);
        }

        return view('vagas.show', [
            'id' => $vaga,
            'vaga' => $vagas[$vaga],
        ]);
    }
}
