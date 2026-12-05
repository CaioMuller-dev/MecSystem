<?php

namespace App\Http\Controllers;

use App\Models\OsItemServico;
use App\Models\OrdemServico;
use App\Models\Servico;
use App\Models\Funcionario;
use Illuminate\Http\Request;

class OsItemServicoController extends Controller
{
    public function index()
    {
        $itensServico = OsItemServico::with([
            'ordemServico',
            'servico',
            'mecanico'
        ])->paginate(10);

        return view('os-itens-servico.index', compact('itensServico'));
    }

    public function create()
    {
        $ordensServico = OrdemServico::all();
        $servicos = Servico::all();
        $mecanicos = Funcionario::all();

        return view('os-itens-servico.create', compact(
            'ordensServico',
            'servicos',
            'mecanicos'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'servico_id' => ['required', 'exists:servicos,id'],
            'mecanico_id' => ['required', 'exists:funcionarios,id'],
            'quantidade' => ['required', 'numeric', 'min:0.001'],
            'preco_aplicado' => ['required', 'numeric', 'min:0'],
        ]);

        OsItemServico::create($request->all());

        return redirect()->route('os-itens-servico.index')
            ->with('success', 'Item de serviço cadastrado com sucesso!');
    }

    public function edit(OsItemServico $osItemServico)
    {
        $ordensServico = OrdemServico::all();
        $servicos = Servico::all();
        $mecanicos = Funcionario::all();

        return view('os-itens-servico.edit', compact(
            'osItemServico',
            'ordensServico',
            'servicos',
            'mecanicos'
        ));
    }

    public function update(Request $request, OsItemServico $osItemServico)
    {
        $request->validate([
            'ordem_servico_id' => ['required', 'exists:ordens_servico,id'],
            'servico_id' => ['required', 'exists:servicos,id'],
            'mecanico_id' => ['required', 'exists:funcionarios,id'],
            'quantidade' => ['required', 'numeric', 'min:0.001'],
            'preco_aplicado' => ['required', 'numeric', 'min:0'],
        ]);

        $osItemServico->update($request->all());

        return redirect()->route('os-itens-servico.index')
            ->with('success', 'Item de serviço atualizado com sucesso!');
    }

    public function destroy(OsItemServico $osItemServico)
    {
        $osItemServico->delete();

        return redirect()->route('os-itens-servico.index')
            ->with('success', 'Item de serviço excluído com sucesso!');
    }
}
