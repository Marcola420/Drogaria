@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Perfil do Usuário</h1>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Nome:</strong> Usuário Exemplo</p>
            <p><strong>Email:</strong> usuario@exemplo.com</p>
            <p><strong>Data de Cadastro:</strong> 01/01/2026</p>
            <a href="#" class="btn btn-primary">Editar Perfil</a>
        </div>
    </div>
</div>
@endsection