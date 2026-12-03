<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;
use App\Models\OrdemServico;
use Illuminate\Http\Request;

class PagamentoController extends Controller
{
    public function index()
    {
        $pagamentos = Pagamento::with(['ordemServico','user','movimentacaoCaixa'])
            ->paginate(10);

        return view('pagamentos.index', compact('pagamentos'));
    }

    public function create()
    {
        $ordensServico = OrdemServico::all();

        return view('pagamentos.create', compact('ordensServico'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'data_pagamento' => ['required', 'date'],
            'valor' => ['required', 'numeric', 'min:0.01'],
            'forma_pagamento' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        Pagamento::create($request->all());

        return redirect()->route('pagamentos.index')
            ->with('success', 'Pagamento cadastrado com sucesso!');
    }


    public function edit(Pagamento $pagamento)
    {
        $ordensServico = OrdemServico::all();

        return view('pagamentos.edit', compact('pagamento', 'ordensServico'));
    }

    public function update(Request $request, Pagamento $pagamento)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'data_pagamento' => ['required', 'date'],
            'valor' => ['required', 'numeric', 'min:0.01'],
            'forma_pagamento' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $pagamento->update($request->all());

        return redirect()->route('pagamentos.index')
            ->with('success', 'Pagamento atualizado com sucesso!');
    }

    public function destroy(Pagamento $pagamento)
    {
        $pagamento->delete();

        return redirect()->route('pagamentos.index')
            ->with('success', 'Pagamento excluído com sucesso!');
    }
}
