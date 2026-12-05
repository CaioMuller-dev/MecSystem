<?php

namespace App\Http\Controllers;

use App\Models\Cidade;
use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $clientes = Cliente::query()->with(['cidade', 'veiculos'])
            ->withCount('veiculos')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('nome', 'like', "%{$term}%")
                        ->orWhere('cpf_cnpj', 'like', "%{$term}%")
                        ->orWhere('telefone', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhereHas('cidade', fn ($cidade) => $cidade->where('nome', 'like', "%{$term}%"))
                        ->orWhereHas('veiculos', fn ($veiculo) => $veiculo->where('placa', 'like', "%{$term}%"));
                });
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        $cidades = Cidade::with('estado')->orderBy('nome')->get();
        $cliente = new Cliente;

        return view('clientes.create', compact('cidades', 'cliente'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf_cnpj' => ['nullable', 'string', 'max:18', Rule::unique('clientes', 'cpf_cnpj')],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'cidade_id' => ['nullable', 'exists:cidades,id'],
        ]);

        Cliente::create($validated);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function edit(Cliente $cliente): View
    {
        $cidades = Cidade::with('estado')->orderBy('nome')->get();

        return view('clientes.edit', compact('cliente', 'cidades'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf_cnpj' => ['nullable', 'string', 'max:18', Rule::unique('clientes', 'cpf_cnpj')->ignore($cliente->id)],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'cidade_id' => ['nullable', 'exists:cidades,id'],
        ]);

        $cliente->update($validated);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        if ($cliente->veiculos()->exists()) {
            return Redirect::route('clientes.index')
                ->with('error', 'Não é possível excluir um cliente que possui veículos cadastrados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }
}
