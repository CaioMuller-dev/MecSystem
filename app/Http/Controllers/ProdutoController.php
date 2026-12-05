<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\MovimentacaoEstoque;
use App\Models\Produto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProdutoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'integer', 'exists:categorias,id'],
            'unidade' => ['nullable', Rule::in(array_keys(Produto::UNIDADES))],
            'estoque' => ['nullable', Rule::in(['baixo', 'disponivel'])],
        ]);

        $produtos = Produto::query()->with('categoria')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('descricao', 'like', "%{$term}%")
                        ->orWhere('codigo_barras', 'like', "%{$term}%")
                        ->orWhereHas('categoria', fn ($categoria) => $categoria->where('nome', 'like', "%{$term}%"));
                });
            })
            ->when($filters['categoria'] ?? null, fn ($query, int $categoriaId) => $query->where('categoria_id', $categoriaId))
            ->when($filters['unidade'] ?? null, fn ($query, string $unit) => $query->where('unidade', $unit))
            ->when(($filters['estoque'] ?? null) === 'baixo', fn ($query) => $query->whereColumn('quantidade_estoque', '<=', 'estoque_minimo'))
            ->when(($filters['estoque'] ?? null) === 'disponivel', fn ($query) => $query->whereColumn('quantidade_estoque', '>', 'estoque_minimo'))
            ->orderBy('descricao')
            ->paginate(15)
            ->withQueryString();
        $categorias = Categoria::query()->orderBy('nome')->get(['id', 'nome']);

        return view('produtos.index', compact('produtos', 'categorias'));
    }

    public function create(): View
    {
        return view('produtos.create', [
            'categorias' => Categoria::orderBy('nome')->get(),
            'produto' => new Produto,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo_barras' => ['nullable', 'string', 'max:50', Rule::unique('produtos', 'codigo_barras')],
            'descricao' => ['required', 'string', 'max:180'],
            'unidade' => ['required', Rule::in(array_keys(Produto::UNIDADES))],
            'preco_custo' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'preco_venda' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'quantidade_estoque' => $this->quantityRules($request->string('unidade')->toString()),
            'estoque_minimo' => $this->quantityRules($request->string('unidade')->toString()),
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        DB::transaction(function () use ($validated, $request): void {
            $produto = Produto::create($validated);

            if ((float) $produto->quantidade_estoque > 0) {
                MovimentacaoEstoque::create([
                    'produto_id' => $produto->id,
                    'tipo' => 'entrada',
                    'quantidade' => $produto->quantidade_estoque,
                    'custo_unitario' => $produto->preco_custo,
                    'observacao' => 'Saldo inicial do cadastro do produto.',
                    'user_id' => $request->user()->id,
                ]);
            }
        });

        return redirect()->route('produtos.index')
            ->with('success', 'Produto cadastrado e saldo inicial registrado no estoque.');
    }

    public function edit(Produto $produto): View
    {
        return view('produtos.edit', [
            'produto' => $produto,
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        $validated = $request->validate([
            'codigo_barras' => ['nullable', 'string', 'max:50', Rule::unique('produtos', 'codigo_barras')->ignore($produto->id)],
            'descricao' => ['required', 'string', 'max:180'],
            'unidade' => ['required', Rule::in(array_keys(Produto::UNIDADES))],
            'preco_custo' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'preco_venda' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'estoque_minimo' => $this->quantityRules($request->string('unidade')->toString()),
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        $produto->update($validated);

        return redirect()->route('produtos.index')
            ->with('success', 'Produto atualizado. O saldo de estoque é controlado pelas movimentações.');
    }

    public function addStock(Request $request, Produto $produto): RedirectResponse
    {
        $validated = $request->validate([
            'quantidade' => $this->quantityRules($produto->unidade, true),
            'custo_unitario' => ['nullable', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'observacao' => ['nullable', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($validated, $produto, $request): void {
            $produtoBloqueado = Produto::query()->lockForUpdate()->findOrFail($produto->id);
            $novoSaldo = (float) $produtoBloqueado->quantidade_estoque + (float) $validated['quantidade'];

            if ($novoSaldo > 99999999.99) {
                throw ValidationException::withMessages(['quantidade' => 'A quantidade excede o limite de estoque do produto.']);
            }

            $produtoBloqueado->increment('quantidade_estoque', $validated['quantidade']);

            MovimentacaoEstoque::create([
                'produto_id' => $produtoBloqueado->id,
                'tipo' => 'entrada',
                'quantidade' => $validated['quantidade'],
                'custo_unitario' => $validated['custo_unitario'] ?? $produtoBloqueado->preco_custo,
                'observacao' => $validated['observacao'] ?? 'Entrada manual de estoque.',
                'user_id' => $request->user()->id,
            ]);
        });

        return redirect()->route('produtos.index')->with('success', "Entrada registrada para {$produto->descricao}.");
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->movimentacoes()->exists() || $produto->itensOrdemServico()->exists()) {
            return Redirect::route('produtos.index')
                ->with('error', 'Não é possível excluir um produto que possui histórico de estoque ou ordens de serviço.');
        }

        $produto->delete();

        return redirect()->route('produtos.index')
            ->with('success', 'Produto excluído com sucesso.');
    }

    /**
     * @return array<int, string>
     */
    private function quantityRules(string $unit, bool $mustBePositive = false): array
    {
        return [
            'required',
            'numeric',
            $mustBePositive ? 'gt:0' : 'min:0',
            'max:99999999.99',
            in_array($unit, Produto::UNIDADES_FRACIONAVEIS, true) ? 'decimal:0,2' : 'integer',
        ];
    }
}
