<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link do bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/geral.css') }}">
    <title>Aula Laravel</title>
</head>

<body>
    <form action="{{ route('users.store')}}" method="POST" class="mt-5 rounded-5 px-4 py-3">
        @csrf
        <h1 class="text-center">Cadastrar Usuários</h1>
        <label for="name" class="form-label mt-4">Nome:</label>
        <input type="text" id="name" name="name" placeholder="Digite o seu nome" value="{{ old ('name')}}" class="form-control p-1" required>
        <br><br>
        <label for="email" class="form-label">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Digite o seu e-mail" value="{{ old ('email')}}" class="form-control p-1" required>
        <br><br>
        <label for="password" class="form-label">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Digite a sua senha" value="{{ old ('password')}}" class="form-control p-1 " required>
        <br><br>

        <div class="botoes d-flex justify-content-between w-100">
            <button type="submit" class="btn btn-primary">Cadastrar</button>
            <a href="{{ route('welcome') }}" class="btn btn-danger">Voltar</a>
        </div>
    </form>
</body>

</html>