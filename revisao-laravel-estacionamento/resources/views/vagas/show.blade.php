@extends('layouts.app')
@section('titulo', 'Vaga '.$vaga['codigo'])
@section('conteudo')
<h1>Vaga {{ $vaga['codigo'] }}</h1>
<p>Tipo de veículo: {{ $vaga['tipo'] }}</p>
<p>Localização: {{ $vaga['local'] }}</p>
<a href="{{ route('vagas.index') }}">Voltar para as vagas</a>
@endsection
