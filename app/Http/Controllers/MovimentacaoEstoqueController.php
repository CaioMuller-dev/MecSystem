<?php

namespace App\Http\Controllers;

use App\Models\MovimentacaoEstoque;
use App\Models\Produto;
use App\Models\OrdemServico;
use Illuminate\Http\Request;

class MovimentacaoEstoqueController extends Controller
{
    public function index()
    {
        $movimentacoes = MovimentacaoEstoque::with(['produto','ordemServico','user'])
            ->paginate(10);

        return view('movimentacoes-estoque.index', compact('movimentacoes'));
    }

    public function create()
    {
        $produtos = Produto::all();
        $ordensServico = OrdemServico::all();

        return view('movimentacoes-estoque.create', compact('produtos', 'ordensServico'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produto_id' => ['required', 'exists:produtos,id'],
            'data_movimento' => ['required', 'date'],
            'tipo' => ['required', 'string', 'max:255'],
            'quantidade' => ['required', 'numeric', 'min:0.01'],
            'custo_unitario' => ['required', 'numeric', 'min:0'],
            'ordem_servico_id' => ['nullable', 'exists:ordens_servico,id'],
            'user_id' => ['required', 'exists:users,id'],
            'observacao' => ['nullable', 'string'],
        ]);

        MovimentacaoEstoque::create($request->all());

        return redirect()->route('movimentacoes-estoque.index')
            ->with('success', 'Movimentação cadastrada com sucesso!');
    }

    public function edit(MovimentacaoEstoque $movimentacaoEstoque)
    {
        $produtos = Produto::all();
        $ordensServico = OrdemServico::all();

        return view('movimentacoes-estoque.edit', compact(
            'movimentacaoEstoque',
            'produtos',
            'ordensServico'
        ));
    }

    public function update(Request $request, MovimentacaoEstoque $movimentacaoEstoque)
    {
        $request->validate([
            'produto_id' => ['required', 'exists:produtos,id'],
            'data_movimento' => ['required', 'date'],
            'tipo' => ['required', 'string', 'max:255'],
            'quantidade' => ['required', 'numeric', 'min:0.01'],
            'custo_unitario' => ['required', 'numeric', 'min:0'],
            'ordem_servico_id' => ['nullable', 'exists:ordens_servico,id'],
            'user_id' => ['required', 'exists:users,id'],
            'observacao' => ['nullable', 'string'],
        ]);

        $movimentacaoEstoque->update($request->all());

        return redirect()->route('movimentacoes-estoque.index')
            ->with('success', 'Movimentação atualizada com sucesso!');
    }

    public function destroy(MovimentacaoEstoque $movimentacaoEstoque)
    {
        $movimentacaoEstoque->delete();

        return redirect()->route('movimentacoes-estoque.index')
            ->with('success', 'Movimentação excluída com sucesso!');
    }
}
