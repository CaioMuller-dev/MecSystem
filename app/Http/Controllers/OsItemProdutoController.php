<?php

namespace App\Http\Controllers;

use App\Models\OsItemProduto;
use App\Models\OrdemServico;
use App\Models\Produto;
use Illuminate\Http\Request;

class OsItemProdutoController extends Controller
{
    public function index()
    {
        $itensProduto = OsItemProduto::with(['ordemServico','produto'])
            ->paginate(10);

        return view('os-itens-produto.index', compact('itensProduto'));
    }

    public function create()
    {
        $ordensServico = OrdemServico::all();
        $produtos = Produto::all();

        return view('os-itens-produto.create', compact('ordensServico', 'produtos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'produto_id' => ['required', 'exists:produtos,id'],
            'quantidade' => ['required', 'numeric', 'min:0.001'],
            'preco_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        OsItemProduto::create($request->all());

        return redirect()->route('os-itens-produto.index')
            ->with('success', 'Item de produto cadastrado com sucesso!');
    }

    public function edit(OsItemProduto $osItemProduto)
    {
        $ordensServico = OrdemServico::all();
        $produtos = Produto::all();

        return view('os-itens-produto.edit', compact(
            'osItemProduto',
            'ordensServico',
            'produtos'
        ));
    }

    public function update(Request $request, OsItemProduto $osItemProduto)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'produto_id' => ['required', 'exists:produtos,id'],
            'quantidade' => ['required', 'numeric', 'min:0.001'],
            'preco_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        $osItemProduto->update($request->all());

        return redirect()->route('os-itens-produto.index')
            ->with('success', 'Item de produto atualizado com sucesso!');
    }

    public function destroy(OsItemProduto $osItemProduto)
    {
        $osItemProduto->delete();

        return redirect()->route('os-itens-produto.index')
            ->with('success', 'Item de produto excluído com sucesso!');
    }
}
