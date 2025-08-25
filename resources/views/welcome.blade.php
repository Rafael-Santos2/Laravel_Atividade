<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Link do bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/geral.css') }}">
    <title>Aula de Laravel</title>
    <!-- link favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.png') }}">
</head>

<body>
    <div class="principal rounded-5 p-5 d-flex align-items-center justify-content-between">
        <h1>Cadastro Laravel</h1>
        <a href="{{ route('users.create')}}" class="link btn btn-success p-2 mt-2 z-1">Cadastro</a>
        <a href="{{ route('users.index') }}" class="btn btn-primary mt-3">Ver Usuários</a>
    </div>
</body>

</html>