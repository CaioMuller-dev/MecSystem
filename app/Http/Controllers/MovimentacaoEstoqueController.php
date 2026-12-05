<?php

namespace App\Http\Controllers;

use App\Models\MovimentacaoEstoque;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovimentacaoEstoqueController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', Rule::in(['entrada', 'saida'])],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
        ]);

        $movimentacoes = MovimentacaoEstoque::query()->with(['produto', 'ordemServico', 'user'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('observacao', 'like', "%{$term}%")
                        ->orWhereHas('produto', fn ($produto) => $produto->where('descricao', 'like', "%{$term}%")->orWhere('codigo_barras', 'like', "%{$term}%"))
                        ->orWhereHas('ordemServico', fn ($ordem) => $ordem->where('id', 'like', "%{$term}%"))
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['tipo'] ?? null, fn ($query, string $tipo) => $query->where('tipo', $tipo))
            ->when($filters['de'] ?? null, fn ($query, string $date) => $query->whereDate('data_movimento', '>=', $date))
            ->when($filters['ate'] ?? null, fn ($query, string $date) => $query->whereDate('data_movimento', '<=', $date))
            ->latest('data_movimento')
            ->paginate(25)
            ->withQueryString();

        return view('movimentacoes-estoque.index', compact('movimentacoes'));
    }
}
