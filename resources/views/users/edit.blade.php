<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
  <div class="container mt-5">
    <h1>Editar Usuário</h1>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="mt-3">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="name" class="form-label">Nome:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail:</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Senha (deixe em branco para não alterar):</label>
        <input type="password" id="password" name="password" class="form-control" />
      </div>

      <button type="submit" class="btn btn-primary">Salvar Alterações</button>
      <a href="{{ route('users.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
  </div>
</body>
</html>
