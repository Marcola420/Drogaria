<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /*
     * Parte pública do site — usuário acessa e pesquisa produtos
     */
    public function site()
    {
        $produtos = Produto::paginate(10); // Paginação pública
        return view('site.produtos', compact('produtos'));
    }

    public function buscar(Request $request)
    {
        $pesquisa = $request->input('pesquisa');

        $produtos = Produto::where('nome', 'like', '%' . $pesquisa . '%')->paginate(10);

        return view('site.produtos', compact('produtos'));
    }


    /*
     * CRUD do painel administrativo — já existente
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $produtos = Produto::when($search, function ($query, $search) {
            return $query->where('nome', 'like', "%$search%");
        })->paginate(5);

        return view('produtos.index', compact('produtos', 'search'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'descricao' => 'nullable',
            'preco' => 'required|numeric|min:0',
        ]);

        Produto::create($request->all());

        return redirect()->route('produtos.index')
            ->with('success', 'Produto cadastrado com sucesso!');
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'descricao' => 'nullable',
            'preco' => 'required|numeric|min:0',
        ]);

        $produto->update($request->all());

        return redirect()->route('produtos.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')
            ->with('success', 'Produto deletado com sucesso!');
    }
}