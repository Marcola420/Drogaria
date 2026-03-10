<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DrogaFarma')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
        }

        /* Navbar */
        .navbar, .card {
            background-color: #1f1f1f;
        }
        .navbar-brand, .nav-link, .btn-link {
            color: #e0e0e0 !important;
        }
        .nav-link:hover, .navbar-brand:hover {
            color: #90caf9 !important;
        }

        /* Botão primário */
        .btn-primary {
            background-color: #2196f3;
            border-color: #2196f3;
        }
        .btn-primary:hover {
            background-color: #1976d2;
            border-color: #1976d2;
        }

        /* Cards de dashboard */
        .card-dashboard {
            background-color: #1e1e1e;
            color: #e0e0e0;
            transition: transform 0.2s;
        }
        .card-dashboard:hover {
            transform: scale(1.05);
        }

        /* Inputs, selects e textareas escuros */
        .form-dark {
            background-color: #2c2c2c !important;
            color: #e0e0e0 !important;
            border: 1px solid #444 !important;
        }
        .form-dark:focus {
            background-color: #2c2c2c !important;
            color: #e0e0e0 !important;
            border-color: #2196f3 !important;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.5) !important;
        }

        /* Alertas */
        .alert-danger {
            background-color: #b71c1c;
            color: #fff;
            border: none;
        }

        /* Tabelas escuras */
        .table, .table th, .table td {
            background-color: #1e1e1e;
            color: #e0e0e0;
            border-color: #333;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">Pagina Inicial</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('clientes.index') }}">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('produtos.index') }}">Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('perfil.index') }}">Perfil</a></li>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link" style="padding:0;">Sair</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>