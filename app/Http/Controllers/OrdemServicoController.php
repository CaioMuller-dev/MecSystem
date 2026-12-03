<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Veiculo;
use App\Models\Funcionario;
use Illuminate\Http\Request;

class OrdemServicoController extends Controller
{
    public function index()
    {
        $ordensServico = OrdemServico::with(['veiculo','mecanico','userAbertura','itensProduto','itensServico','pagamentos'])
            ->paginate(10);

        return view('ordens-servico.index', compact('ordensServico'));
    }

    public function create()
    {
        $veiculos = Veiculo::all();
        $mecanicos = Funcionario::all();

        return view('ordens-servico.create', compact('veiculos', 'mecanicos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'data_abertura' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],
            'observacoes' => ['nullable', 'string'],
            'desconto' => ['required', 'numeric', 'min:0'],
            'veiculo_id' => ['required', 'exists:veiculos,id'],
            'mecanico_id' => ['required', 'exists:funcionarios,id'],
            'user_abertura_id' => ['required', 'exists:users,id'],
            'data_inicio_real' => ['nullable', 'date'],
            'data_fim_real' => ['nullable', 'date', 'after_or_equal:data_inicio_real'],
        ]);

        OrdemServico::create($request->all());

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço cadastrada com sucesso!');
    }

    public function edit(OrdemServico $ordemServico)
    {
        $veiculos = Veiculo::all();
        $mecanicos = Funcionario::all();

        return view('ordens-servico.edit', compact(
            'ordemServico',
            'veiculos',
            'mecanicos'
        ));
    }

    public function update(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'data_abertura' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],
            'observacoes' => ['nullable', 'string'],
            'desconto' => ['required', 'numeric', 'min:0'],
            'veiculo_id' => ['required', 'exists:veiculos,id'],
            'mecanico_id' => ['required', 'exists:funcionarios,id'],
            'user_abertura_id' => ['required', 'exists:users,id'],
            'data_inicio_real' => ['nullable', 'date'],
            'data_fim_real' => ['nullable', 'date', 'after_or_equal:data_inicio_real'],
        ]);

        $ordemServico->update($request->all());

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço atualizada com sucesso!');
    }

    public function destroy(OrdemServico $ordemServico)
    {
        $ordemServico->delete();

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço excluída com sucesso!');
    }
}
