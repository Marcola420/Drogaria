@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Produtos</h1>

    <!-- Mensagem de sucesso -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Formulário de busca -->
    <form method="GET" action="{{ route('produtos.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nome..." value="{{ $search }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="{{ route('produtos.index') }}" class="btn btn-secondary ms-2">Limpar</a>
    </form>

    <!-- Botão criar produto -->
    <a href="{{ route('produtos.create') }}" class="btn btn-success mb-3">Novo Produto</a>

    <!-- Tabela de produtos -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço (R$)</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtos as $produto)
            <tr>
                <td>{{ $produto->id }}</td>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->descricao }}</td>
                <td>{{ number_format($produto->preco, 2, ',', '.') }}</td>
                <td>
                    <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-sm btn-primary">Editar</a>

                    <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirma exclusão?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Nenhum produto encontrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Paginação -->
    <div>
        {{ $produtos->withQueryString()->links() }}
    </div>
</div>
@endsection