@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Bem-vindo ao Sistema da Farmácia!</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('clientes.index') }}" style="text-decoration: none;">
                <div class="card card-dashboard p-3">
                    <div class="card-body">
                        <h3 class="card-title">Clientes</h3>
                        <p class="card-text">Gerenciar clientes cadastrados.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('produtos.index') }}" style="text-decoration: none;">
                <div class="card card-dashboard p-3">
                    <div class="card-body">
                        <h3 class="card-title">Produtos</h3>
                        <p class="card-text">Gerenciar produtos disponíveis.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('perfil.index') }}" style="text-decoration: none;">
                <div class="card card-dashboard p-3">
                    <div class="card-body">
                        <h3 class="card-title">Perfil</h3>
                        <p class="card-text">Visualizar e editar seu perfil.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection