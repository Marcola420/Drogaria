@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Meu Perfil</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4" style="background-color: #2c2c2c; color: #e0e0e0;">
        <form method="POST" action="{{ route('perfil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" id="name" name="name" class="form-control form-dark" value="{{ $usuario->name }}" required />
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control form-dark" value="{{ $usuario->email }}" required />
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Nova Senha</label>
                <input type="password" id="password" name="password" class="form-control form-dark" placeholder="Deixe em branco para não alterar" />
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-dark" placeholder="Confirme a senha" />
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Perfil</button>
        </form>
    </div>
</div>
@endsection