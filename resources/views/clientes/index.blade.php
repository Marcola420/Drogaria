@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Clientes</h1>

    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    
    <form method="GET" action="{{ route('clientes.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nome..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary ms-2">Limpar</a>
    </form>

    
    <a href="{{ route('clientes.create') }}" class="btn btn-success mb-3">Novo Cliente</a>

    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nome }}</td>
                <td>{{ $cliente->email }}</td>
                <td>
                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-primary">Editar</a>

                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirma exclusão?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Nenhum cliente encontrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    
    <div>
        {{ $clientes->withQueryString()->links() }}
    </div>
</div>
@endsection