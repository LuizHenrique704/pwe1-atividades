@extends('layouts.app')
@section('titulo', 'Início')
@section('conteudo')
<h1>{{ $sistema }}</h1>
<p>Tema {{ $tema }}</p>
<p>Consulte o valor por hora de carros e motos ou cadastre um veículo.</p>
@endsection
