@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Carro</h1>

    <form action="{{ route('carros.update', $carro) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Placa</label>
            <input type="text" name="placa" value="{{ $carro->placa }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" value="{{ $carro->modelo }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dono</label>
            <select name="pessoa_id" class="form-control" required>
                @foreach($pessoas as $pessoa)
                    <option value="{{ $pessoa->id }}" {{ $carro->pessoa_id == $pessoa->id ? 'selected' : '' }}>
                        {{ $pessoa->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Atualizar</button>
        <a href="{{ route('carros.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>
@endsection
