<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Funcionario;
use App\Models\Veiculo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgendamentoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['Agendado', 'Confirmado', 'Concluido', 'Cancelado'])],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
        ]);

        $agendamentos = Agendamento::query()->with(['veiculo.cliente', 'mecanico'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('status', 'like', "%{$term}%")
                        ->orWhereHas('veiculo', function ($veiculo) use ($term): void {
                            $veiculo->where('placa', 'like', "%{$term}%")
                                ->orWhere('modelo', 'like', "%{$term}%")
                                ->orWhere('marca', 'like', "%{$term}%")
                                ->orWhereHas('cliente', fn ($cliente) => $cliente->where('nome', 'like', "%{$term}%"));
                        })
                        ->orWhereHas('mecanico', fn ($mecanico) => $mecanico->where('nome', 'like', "%{$term}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['de'] ?? null, fn ($query, string $date) => $query->whereDate('data_hora_inicio', '>=', $date))
            ->when($filters['ate'] ?? null, fn ($query, string $date) => $query->whereDate('data_hora_inicio', '<=', $date))
            ->orderBy('data_hora_inicio')
            ->paginate(15)
            ->withQueryString();

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create(): View
    {
        return view('agendamentos.create', [
            'agendamento' => new Agendamento,
            'veiculos' => Veiculo::with('cliente')->orderBy('placa')->get(),
            'mecanicos' => Funcionario::where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'data_hora_inicio' => ['required', 'date', 'after_or_equal:now'],
            'data_hora_fim' => ['required', 'date', 'after:data_hora_inicio'],
            'status' => ['required', Rule::in(['Agendado', 'Confirmado', 'Concluido', 'Cancelado'])],
            'veiculo_id' => ['required', 'exists:veiculos,id'],
            'mecanico_id' => ['nullable', 'exists:funcionarios,id'],
        ]);

        Agendamento::create($validated);

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento cadastrado com sucesso.');
    }

    public function edit(Agendamento $agendamento): View
    {
        return view('agendamentos.edit', [
            'agendamento' => $agendamento,
            'veiculos' => Veiculo::with('cliente')->orderBy('placa')->get(),
            'mecanicos' => Funcionario::where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function update(Request $request, Agendamento $agendamento): RedirectResponse
    {
        $validated = $request->validate([
            'data_hora_inicio' => ['required', 'date'],
            'data_hora_fim' => ['required', 'date', 'after:data_hora_inicio'],
            'status' => ['required', Rule::in(['Agendado', 'Confirmado', 'Concluido', 'Cancelado'])],
            'veiculo_id' => ['required', 'exists:veiculos,id'],
            'mecanico_id' => ['nullable', 'exists:funcionarios,id'],
        ]);

        $agendamento->update($validated);

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento atualizado com sucesso.');
    }

    public function destroy(Agendamento $agendamento): RedirectResponse
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento excluído com sucesso.');
    }
}
