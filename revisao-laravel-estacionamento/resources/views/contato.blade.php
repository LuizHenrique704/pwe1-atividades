@extends('layouts.app')
@section('titulo', 'Contato')
@section('conteudo')
<h1>Contato com o estacionamento</h1>
<form action="{{ route('contato') }}" method="POST">
    @csrf
    <label for="mensagem">Mensagem (mínimo de 10 caracteres)</label>
    <textarea id="mensagem" name="mensagem" rows="4">{{ old('mensagem') }}</textarea>
    @error('mensagem') <p class="erro">{{ $message }}</p> @enderror
    <button type="submit">Enviar mensagem</button>
</form>
@endsection
