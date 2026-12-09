@extends('layouts.app')
@section('titulo', 'Página não encontrada')
@section('conteudo')
<h1>Página não encontrada</h1>
<p>Confira o endereço ou volte ao <a href="{{ route('inicio') }}">início</a>.</p>
@endsection
