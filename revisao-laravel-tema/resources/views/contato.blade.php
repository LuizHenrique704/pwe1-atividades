@extends('layouts.app')
@section('titulo', 'Contato')
@section('conteudo')
<h1>Contato</h1>
<form method="POST" action="{{ route('contato') }}">
    @csrf
    <label>
        Mensagem
        <input name="mensagem" value="{{ old('mensagem') }}">
    </label>
    @error('mensagem')
        <small class="erro">{{ $message }}</small>
    @enderror
    <button>Enviar</button>
</form>
@endsection
