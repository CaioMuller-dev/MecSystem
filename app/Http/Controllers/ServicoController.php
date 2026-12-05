<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    public function index()
    {
        $servicos = Servico::with('itensOrdemServico')->paginate(10);

        return view('servicos.index', compact('servicos'));
    }

    public function create()
    {
        return view('servicos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'preco_base' => ['required', 'numeric', 'min:0'],
            'tempo_estimado_min' => ['required', 'integer', 'min:1'],
            'ativo' => ['required', 'boolean'],
        ]);

        Servico::create($request->all());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    public function edit(Servico $servico)
    {
        return view('servicos.edit', compact('servico'));
    }

    public function update(Request $request, Servico $servico)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'preco_base' => ['required', 'numeric', 'min:0'],
            'tempo_estimado_min' => ['required', 'integer', 'min:1'],
            'ativo' => ['required', 'boolean'],
        ]);

        $servico->update($request->all());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Servico $servico)
    {
        $servico->delete();

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço excluído com sucesso!');
    }
}
