<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Lista todos os produtos (Para a página de stock)
     */
    public function index()
    {
        $produtos = Produto::orderBy('nome', 'asc')->get();
        return view('produto', compact('produtos'));
    }

    /**
     * Salva um novo produto (Equivalente ao seu produto_process.php)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'preco_venda' => 'required|numeric',
            'estoque_atual' => 'required|integer',
        ]);

        Produto::create($request->all());

        return response()->json(['success' => true, 'message' => 'Produto adicionado ao inventário!']);
    }

    /**
     * Atualiza o stock ou preço
     */
    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($request->all());

        return response()->json(['success' => true, 'message' => 'Produto atualizado!']);
    }
}