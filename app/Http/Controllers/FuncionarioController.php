<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class FuncionarioController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ativo' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $funcionarios = Funcionario::query()->withCount(['agendamentos', 'ordensServico', 'itensServico'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('nome', 'like', "%{$term}%")
                        ->orWhere('cargo', 'like', "%{$term}%")
                        ->orWhere('cpf', 'like', "%{$term}%")
                        ->orWhere('telefone', 'like', "%{$term}%");
                });
            })
            ->when(isset($filters['ativo']), fn ($query) => $query->where('ativo', (bool) $filters['ativo']))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('funcionarios.index', compact('funcionarios'));
    }

    public function create(): View
    {
        return view('funcionarios.create', ['funcionario' => new Funcionario]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cargo' => ['required', 'string', 'max:60'],
            'cpf' => ['nullable', 'string', 'max:14', Rule::unique('funcionarios', 'cpf')],
            'telefone' => ['nullable', 'string', 'max:20'],
        ]);

        Funcionario::create([...$validated, 'ativo' => true]);

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário cadastrado.');
    }

    public function edit(Funcionario $funcionario): View
    {
        return view('funcionarios.edit', compact('funcionario'));
    }

    public function update(Request $request, Funcionario $funcionario): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cargo' => ['required', 'string', 'max:60'],
            'cpf' => ['nullable', 'string', 'max:14', Rule::unique('funcionarios', 'cpf')->ignore($funcionario->id)],
            'telefone' => ['nullable', 'string', 'max:20'],
            'ativo' => ['required', 'boolean'],
        ]);

        $funcionario->update($validated);

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário atualizado.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        if ($funcionario->agendamentos()->exists() || $funcionario->ordensServico()->exists() || $funcionario->itensServico()->exists()) {
            return Redirect::route('funcionarios.index')
                ->with('error', 'Não é possível excluir um funcionário vinculado a agendamentos ou ordens de serviço.');
        }

        $funcionario->delete();

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário excluído.');
    }
}
