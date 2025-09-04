@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Cadastrar Pessoa</h1>
    <form action="{{ route('pessoas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button class="btn btn-success">Salvar</button>
    </form>
</div>
@endsection
