@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Pessoa</h1>
    <form action="{{ route('pessoas.update', $pessoa) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" value="{{ $pessoa->nome }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" value="{{ $pessoa->email }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Atualizar</button>
    </form>
</div>
@endsection
