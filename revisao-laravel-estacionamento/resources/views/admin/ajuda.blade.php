@extends('layouts.app')
@section('titulo', 'Ajuda — Administração')
@section('conteudo')
<h1>Ajuda da Área Administrativa</h1>
<p>Este painel exibe o resumo dos veículos adicionados na sessão atual e permite limpar todos os cadastros temporários de uma vez.</p>
<p><a href="{{ route('admin.painel') }}">Voltar ao painel</a></p>
@endsection