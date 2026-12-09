@extends('layouts.app')
@section('titulo', 'Cadastrar')
@section('conteudo')
<h1>Cadastrar veículo</h1>
<form method="POST" action="{{ route('veiculos.store') }}">
    @csrf
    <p>
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">Selecione</option>
            <option value="carro" @selected(old('tipo') === 'carro')>Carro</option>
            <option value="moto" @selected(old('tipo') === 'moto')>Moto</option>
        </select>
        @error('tipo') <small class="erro">{{ $message }}</small> @enderror
    </p>
    <p>
        <label for="modelo">Modelo</label>
        <input id="modelo" name="modelo" value="{{ old('modelo') }}">
        @error('modelo') <small class="erro">{{ $message }}</small> @enderror
    </p>
    <p>
        <label for="placa">Placa (ex.: ABC1D23)</label>
        <input id="placa" name="placa" value="{{ old('placa') }}">
        @error('placa') <small class="erro">{{ $message }}</small> @enderror
    </p>
    <button>Cadastrar</button>
</form>
@endsection
