<?php

namespace App\Http\Controllers;

use App\Models\MovimentacaoCaixa;
use App\Models\Pagamento;
use Illuminate\Http\Request;

class MovimentacaoCaixaController extends Controller
{
    public function index()
    {
        $movimentacoes = MovimentacaoCaixa::with(['pagamento', 'user'])
            ->paginate(10);

        return view('movimentacoes-caixa.index', compact('movimentacoes'));
    }

    public function create()
    {
        $pagamentos = Pagamento::all();

        return view('movimentacoes-caixa.create', compact('pagamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'data_movimento' => ['required', 'date'],
            'tipo' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0'],
            'forma_pagamento' => ['required', 'string', 'max:255'],
            'pagamento_id' => ['nullable', 'exists:pagamentos,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        MovimentacaoCaixa::create($request->all());

        return redirect()->route('movimentacoes-caixa.index')
            ->with('success', 'Movimentação cadastrada com sucesso!');
    }

    public function edit(MovimentacaoCaixa $movimentacaoCaixa)
    {
        $pagamentos = Pagamento::all();

        return view('movimentacoes-caixa.edit', compact('movimentacaoCaixa', 'pagamentos'));
    }

    public function update(Request $request, MovimentacaoCaixa $movimentacaoCaixa)
    {
        $request->validate([
            'data_movimento' => ['required', 'date'],
            'tipo' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0'],
            'forma_pagamento' => ['required', 'string', 'max:255'],
            'pagamento_id' => ['nullable', 'exists:pagamentos,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $movimentacaoCaixa->update($request->all());

        return redirect()->route('movimentacoes-caixa.index')
            ->with('success', 'Movimentação atualizada com sucesso!');
    }

    public function destroy(MovimentacaoCaixa $movimentacaoCaixa)
    {
        $movimentacaoCaixa->delete();

        return redirect()->route('movimentacoes-caixa.index')
            ->with('success', 'Movimentação excluída com sucesso!');
    }
}

