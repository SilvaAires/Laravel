@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Pessoas</h1>
    <a href="{{ route('pessoas.create') }}" class="btn btn-primary">Nova Pessoa</a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th><th>Nome</th><th>Email</th><th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pessoas as $pessoa)
            <tr>
                <td>{{ $pessoa->id }}</td>
                <td>{{ $pessoa->nome }}</td>
                <td>{{ $pessoa->email }}</td>
                <td>
                    <a href="{{ route('pessoas.edit', $pessoa) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('pessoas.destroy', $pessoa) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
