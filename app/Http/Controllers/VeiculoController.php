<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Veiculo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class VeiculoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'cliente' => ['nullable', 'integer', 'exists:clientes,id'],
        ]);

        $veiculos = Veiculo::query()->with('cliente')
            ->withCount(['agendamentos', 'ordensServico'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('placa', 'like', "%{$term}%")
                        ->orWhere('modelo', 'like', "%{$term}%")
                        ->orWhere('marca', 'like', "%{$term}%")
                        ->orWhereHas('cliente', fn ($cliente) => $cliente->where('nome', 'like', "%{$term}%"));
                });
            })
            ->when($filters['cliente'] ?? null, fn ($query, int $clienteId) => $query->where('cliente_id', $clienteId))
            ->orderBy('placa')
            ->paginate(10)
            ->withQueryString();
        $clientesDisponiveis = Cliente::count();
        $clientes = Cliente::query()->orderBy('nome')->get(['id', 'nome']);

        return view('veiculos.index', compact('veiculos', 'clientesDisponiveis', 'clientes'));
    }

    public function create(): View
    {
        $clientes = Cliente::orderBy('nome')->get();
        $veiculo = new Veiculo;

        return view('veiculos.create', compact('clientes', 'veiculo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placa' => ['required', 'string', 'max:10', Rule::unique('veiculos', 'placa')],
            'modelo' => ['required', 'string', 'max:60'],
            'marca' => ['nullable', 'string', 'max:60'],
            'ano' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'cor' => ['nullable', 'string', 'max:30'],
            'cliente_id' => ['required', 'exists:clientes,id'],
        ]);

        Veiculo::create($validated);

        return redirect()->route('veiculos.index')
            ->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Veiculo $veiculo): View
    {
        $clientes = Cliente::orderBy('nome')->get();

        return view('veiculos.edit', compact('veiculo', 'clientes'));
    }

    public function update(Request $request, Veiculo $veiculo): RedirectResponse
    {
        $validated = $request->validate([
            'placa' => ['required', 'string', 'max:10', Rule::unique('veiculos', 'placa')->ignore($veiculo->id)],
            'modelo' => ['required', 'string', 'max:60'],
            'marca' => ['nullable', 'string', 'max:60'],
            'ano' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'cor' => ['nullable', 'string', 'max:30'],
            'cliente_id' => ['required', 'exists:clientes,id'],
        ]);

        $veiculo->update($validated);

        return redirect()->route('veiculos.index')
            ->with('success', 'Veículo atualizado com sucesso!');
    }

    public function destroy(Veiculo $veiculo): RedirectResponse
    {
        if ($veiculo->agendamentos()->exists() || $veiculo->ordensServico()->exists()) {
            return Redirect::route('veiculos.index')
                ->with('error', 'Não é possível excluir um veículo vinculado a agendamentos ou ordens de serviço.');
        }

        $veiculo->delete();

        return redirect()->route('veiculos.index')
            ->with('success', 'Veículo excluído com sucesso!');
    }
}
