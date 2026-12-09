@extends('layouts.app')
@section('titulo', 'Painel Administrativo')
@section('conteudo')
<h1>Painel Administrativo</h1>

<p>Total de veículos cadastrados na sessão: <strong>{{ count($cadastrados) }}</strong></p>

@if (count($porTipo) > 0)
    <ul>
        @foreach ($porTipo as $tipo => $quantidade)
            <li>{{ ucfirst($tipo) }}: <strong>{{ $quantidade }}</strong></li>
        @endforeach
    </ul>
@else
    <p>Nenhum veículo cadastrado na sessão no momento.</p>
@endif

<form method="POST" action="{{ route('admin.limpar') }}">
    @csrf
    <button type="submit">Limpar cadastros</button>
</form>

<p><a href="{{ route('admin.ajuda') }}">Ajuda da administração</a></p>
@endsection