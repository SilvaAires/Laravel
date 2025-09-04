<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estacionamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Estacionamento</a>
            <div>
                <a href="{{ route('pessoas.index') }}" class="btn btn-light">Pessoas</a>
                <a href="{{ route('carros.index') }}" class="btn btn-light">Carros</a>
            </div>
        </div>
    </nav>
    @yield('content')
</body>
</html>
