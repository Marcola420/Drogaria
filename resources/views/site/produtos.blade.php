@extends('layouts.public')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Farmácia Online</h1>

    <form action="{{ route('site.buscar') }}" method="GET" class="mb-4 d-flex">
        <input type="text" name="pesquisa" class="form-control me-2" placeholder="Buscar produto" value="{{ request('pesquisa') }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>

    @if($produtos->count())
        <div class="row">
            @foreach($produtos as $produto)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $produto->nome }}</h5>
                            <p class="card-text">{{ $produto->descricao }}</p>
                        </div>
                        <div class="card-footer">
                            <strong>Preço: R$ {{ number_format($produto->preco, 2, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Links de paginação --}}
        <div>
            {{ $produtos->appends(request()->query())->links() }}
        </div>
    @else
        <p>Nenhum produto encontrado.</p>
    @endif
</div>
@endsection