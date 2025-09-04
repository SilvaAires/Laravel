@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Novo Carro</h1>

    <form action="{{ route('carros.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Placa</label>
            <input type="text" name="placa" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dono</label>
            <select name="pessoa_id" class="form-control" required>
                <option value="">-- Selecione --</option>
                @foreach($pessoas as $pessoa)
                    <option value="{{ $pessoa->id }}">{{ $pessoa->nome }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Salvar</button>
        <a href="{{ route('carros.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>
@endsection
