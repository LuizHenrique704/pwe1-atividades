@extends('layouts.app')
@section('titulo', 'Simulação')
@section('conteudo')
<h1>Simulação de tarifa</h1>
<p><strong>Veículo:</strong> {{ $veiculo->getModelo() }} ({{ ucfirst($veiculo->tipo()) }} · {{ $veiculo->getPlaca() }})</p>
<p><strong>Horas:</strong> {{ $quantidade }}</p>
<p><strong>Total:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>
<p>
    <a href="{{ route('veiculos.show', $indice) }}">Voltar ao detalhe</a>
    · <a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => $quantidade]) }}?formato=json">Ver em JSON</a>
</p>
@endsection
