@extends('layouts.app')
@section('titulo', 'Veículos')
@section('conteudo')
<h1>Veículos do estacionamento</h1>
<ul>
    @forelse ($veiculos as $indice => $veiculo)
        <li>
            <a href="{{ route('veiculos.show', $indice) }}">{{ $veiculo->getModelo() }}</a>
            ({{ $veiculo->tipo() }}) · {{ $veiculo->getPlaca() }} ·
            2 h por R$ {{ number_format($veiculo->calcularValor(2), 2, ',', '.') }}
        </li>
    @empty
        <li>Nenhum veículo cadastrado.</li>
    @endforelse
</ul>
@endsection
