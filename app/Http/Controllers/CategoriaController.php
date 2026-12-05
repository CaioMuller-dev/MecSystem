<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'produtos' => ['nullable', Rule::in(['com', 'sem'])],
        ]);

        $categorias = Categoria::query()->withCount('produtos')
            ->when($filters['q'] ?? null, fn ($query, string $term) => $query->where('nome', 'like', "%{$term}%"))
            ->when(($filters['produtos'] ?? null) === 'com', fn ($query) => $query->has('produtos'))
            ->when(($filters['produtos'] ?? null) === 'sem', fn ($query) => $query->doesntHave('produtos'))
            ->orderBy('nome')->paginate(15)->withQueryString();

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create', ['categoria' => new Categoria]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('categorias', 'nome')],
        ]);

        Categoria::create($validated);

        return redirect()->route('categorias.index')->with('success', 'Categoria cadastrada.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
        ]);

        $categoria->update($validated);

        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->produtos()->exists()) {
            return Redirect::route('categorias.index')
                ->with('error', 'Não é possível excluir uma categoria que possui produtos.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')->with('success', 'Categoria excluída.');
    }
}
