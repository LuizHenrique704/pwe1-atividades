<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Estacionamento\Carro;
use App\Domain\Estacionamento\Moto;
use App\Domain\Estacionamento\Veiculo;
use Illuminate\Http\Request;
use InvalidArgumentException;

class VeiculoController extends Controller
{
    private function criar(array $dados): Veiculo
    {
        return match ($dados['tipo']) {
            'carro' => new Carro($dados['placa'], $dados['modelo']),
            'moto' => new Moto($dados['placa'], $dados['modelo']),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new Carro('ABC1D23', 'Uno'),
            new Moto('XYZ4E56', 'Biz'),
            new Carro('DEF2345', 'Gol'),
        ];
        $cadastrados = array_map(fn (array $dados) => $this->criar($dados), session('veiculos', []));

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('veiculos.index', ['veiculos' => $this->itens()]);
    }

    public function show(int $indice)
    {
        $veiculo = $this->itens()[$indice] ?? null;
        abort_if($veiculo === null, 404);

        return view('veiculos.show', ['veiculo' => $veiculo]);
    }

    public function json()
    {
        return response()->json(array_map(fn (Veiculo $v) => $v->paraArray(), $this->itens()));
    }

    public function create()
    {
        return view('veiculos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|string|in:carro,moto',
            'modelo' => 'required|string|max:80',
            'placa' => 'required|string|size:7',
        ], [
            'required' => 'Preencha este campo.',
            'placa.size' => 'A placa deve ter sete caracteres.',
            'tipo.in' => 'Escolha carro ou moto.',
            'modelo.max' => 'Use até 80 caracteres.',
        ]);

        try {
            $veiculo = $this->criar($dados);
        } catch (InvalidArgumentException $erro) {
            // Tipo, presença e comprimento já passaram pela validação do formulário.
            return back()->withErrors(['placa' => $erro->getMessage()])->withInput();
        }

        $request->session()->push('veiculos', $veiculo->paraArray());

        return redirect()->route('veiculos.index')
            ->with('sucesso', $veiculo->getModelo().' cadastrado com sucesso!');
    }
}
