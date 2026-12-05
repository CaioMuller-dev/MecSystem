<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Veiculo;
use App\Models\Funcionario;
use Illuminate\Http\Request;

class AgendamentoController extends Controller
{

    public function index()
    {
        $agendamentos = Agendamento::with(['veiculo', 'mecanico'])
            ->paginate(10);

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create()
    {
        $veiculos = Veiculo::all();
        $mecanicos = Funcionario::all();

        return view('agendamentos.create', compact('veiculos', 'mecanicos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'data_hora_inicio' => 'required|date',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
            'status' => 'required|string',
            'veiculo_id' => 'required|exists:veiculos,id',
            'mecanico_id' => 'required|exists:funcionarios,id',
        ]);

        Agendamento::create($request->all());

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento cadastrado com sucesso!');
    }

    public function edit(Agendamento $agendamento)
    {
        $veiculos = Veiculo::all();
        $mecanicos = Funcionario::all();

        return view('agendamentos.edit', compact('agendamento', 'veiculos', 'mecanicos'));
    }

    public function update(Request $request, Agendamento $agendamento)
    {
        $request->validate([
            'data_hora_inicio' => 'required|date',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
            'status' => 'required|string',
            'veiculo_id' => 'required|exists:veiculos,id',
            'mecanico_id' => 'required|exists:funcionarios,id',
        ]);

        $agendamento->update($request->all());

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }


    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento excluído com sucesso!');
    }
}
