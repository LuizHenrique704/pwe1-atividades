@extends('layouts.app')
@section('titulo', 'Sobre')
@section('conteudo')
<h1>Sobre o Estacionamento do Campus</h1>
<p>Sistema de controle de veículos e cálculo de tarifas (versão {{ $versao }}).</p>
<ul>
    <li>Carro: {{ $tarifaCarro }}</li>
    <li>Moto: {{ $tarifaMoto }}</li>
</ul>
@endsection
