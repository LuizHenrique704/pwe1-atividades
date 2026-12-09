@extends('layouts.app')
@section('titulo', 'Vaga ' . $vaga['codigo'])
@section('conteudo')
<h1>Vaga {{ $vaga['codigo'] }}</h1>
<p><strong>Setor:</strong> {{ $vaga['setor'] }}</p>
<p><strong>Tipo:</strong> {{ $vaga['tipo'] }}</p>
<p><strong>Status:</strong> {{ $vaga['status'] }}</p>
<p><a href="{{ route('vagas.index') }}">Voltar às vagas</a></p>
@endsection
