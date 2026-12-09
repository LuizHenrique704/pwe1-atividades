@extends('layouts.app')
@section('titulo', 'Simulação')
@section('conteudo')
<h1>Simulação de tarifa — {{ $veiculo->getModelo() }}</h1>
<p>{{ ucfirst($veiculo->tipo()) }} · Placa {{ $veiculo->getPlaca() }}</p>
<p>Tarifa por hora: R$ {{ number_format($veiculo->calcularTarifaHora(), 2, ',', '.') }}</p>
<p>Duração simulada: <strong>{{ $quantidade }} h</strong></p>
<p>Total estimado: <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></p>
<p><a href="{{ route('veiculos.show', $indice) }}">Voltar para o detalhe</a></p>
@endsection