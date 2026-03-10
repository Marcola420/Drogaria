<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Farmácia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-dark text-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card bg-secondary text-light shadow-sm p-4" style="max-width: 400px; width: 100%;">
        <h2 class="mb-4 text-center">Entrar no Sistema</h2>

        @if($errors->any())
            <div class="alert alert-danger bg-danger text-light border-0">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label text-light">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control bg-dark text-light border-light"
                    placeholder="Digite seu email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                />
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-light">Senha</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control bg-dark text-light border-light"
                    placeholder="Digite sua senha"
                    required
                />
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>