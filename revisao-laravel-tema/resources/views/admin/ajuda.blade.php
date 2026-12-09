@extends('layouts.app')
@section('titulo', 'Ajuda')
@section('conteudo')
<h1>Ajuda do painel</h1>
<p>Os veículos cadastrados ficam salvos na sessão do seu navegador. Use o botão “Limpar cadastros” no painel para remover os registros adicionados durante os testes.</p>
<p><a href="{{ route('admin.painel') }}">Voltar ao painel</a></p>
@endsection
