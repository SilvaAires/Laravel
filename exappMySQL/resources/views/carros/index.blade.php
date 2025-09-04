@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Carros</h1>
    <a href="{{ route('carros.create') }}" class="btn btn-primary mb-3">Novo Carro</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Placa</th>
                <th>Modelo</th>
                <th>Dono</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carros as $carro)
            <tr>
                <td>{{ $carro->placa }}</td>
                <td>{{ $carro->modelo }}</td>
                <td>{{ $carro->pessoa->nome }}</td>
                <td>
                    <a href="{{ route('carros.edit', $carro) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('carros.destroy', $carro) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
