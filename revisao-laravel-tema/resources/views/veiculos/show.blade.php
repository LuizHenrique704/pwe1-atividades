@extends('layouts.app')
@section('titulo', 'Detalhe')
@section('conteudo')
<h1>{{ $veiculo->getModelo() }}</h1>
<p>{{ ucfirst($veiculo->tipo()) }} · Placa {{ $veiculo->getPlaca() }}</p>
<p>Tarifa por hora: R$ {{ number_format($veiculo->calcularTarifaHora(), 2, ',', '.') }}</p>
<ul>
    @foreach ([1, 2, 5] as $horas)
        <li>
            <a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => $horas]) }}">
                Simular {{ $horas }} h
            </a>:
            R$ {{ number_format($veiculo->calcularValor($horas), 2, ',', '.') }}
        </li>
    @endforeach
</ul>
@endsection
