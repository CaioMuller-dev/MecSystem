<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class ServicoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ativo' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $servicos = Servico::query()
            ->when($filters['q'] ?? null, fn ($query, string $term) => $query->where('nome', 'like', "%{$term}%"))
            ->when(isset($filters['ativo']), fn ($query) => $query->where('ativo', (bool) $filters['ativo']))
            ->orderBy('nome')->paginate(15)->withQueryString();

        return view('servicos.index', compact('servicos'));
    }

    public function create(): View
    {
        return view('servicos.create', ['servico' => new Servico]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120', Rule::unique('servicos', 'nome')],
            'preco_base' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'tempo_estimado_min' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);

        Servico::create([...$validated, 'ativo' => true]);

        return redirect()->route('servicos.index')->with('success', 'Serviço cadastrado.');
    }

    public function edit(Servico $servico): View
    {
        return view('servicos.edit', compact('servico'));
    }

    public function update(Request $request, Servico $servico): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120', Rule::unique('servicos', 'nome')->ignore($servico->id)],
            'preco_base' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'tempo_estimado_min' => ['required', 'integer', 'min:1', 'max:65535'],
            'ativo' => ['required', 'boolean'],
        ]);

        $servico->update($validated);

        return redirect()->route('servicos.index')->with('success', 'Serviço atualizado.');
    }

    public function destroy(Servico $servico): RedirectResponse
    {
        if ($servico->itensOrdemServico()->exists()) {
            return Redirect::route('servicos.index')
                ->with('error', 'Não é possível excluir um serviço que já está em uma ordem de serviço.');
        }

        $servico->delete();

        return redirect()->route('servicos.index')->with('success', 'Serviço excluído.');
    }
}
