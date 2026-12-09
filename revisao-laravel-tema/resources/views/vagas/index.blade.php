@extends('layouts.app')
@section('titulo', 'Vagas')
@section('conteudo')
<h1>Vagas do estacionamento</h1>
<ul>
    @foreach ($vagas as $id => $vaga)
        <li>
            <a href="{{ route('vagas.show', $id) }}">Vaga {{ $vaga['codigo'] }}</a>
            — {{ $vaga['setor'] }} ({{ $vaga['tipo'] }} · {{ $vaga['status'] }})
        </li>
    @endforeach
</ul>
@endsection
