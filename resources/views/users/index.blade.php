<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Link do bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <title>Lista de Usuários</title>
</head>

<body>
  <div class="container mt-4">
    <h1 class="editar">Usuários cadastrados</h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Cadastrar Novo Usuário</a>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Email</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
        <tr>
          <td>{{ $user->id }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm">Editar</a>

            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
              @csrf
              @method('DELETE')
              <button onclick="return confirm('Deseja excluir este usuário?')" type="submit" class="btn btn-danger btn-sm">Excluir</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <a href="{{ route('welcome') }}" class="btn btn-danger">Voltar</a>
  </div>
</body>

</html>