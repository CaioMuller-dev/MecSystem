<?php

namespace App\Http\Controllers;

use App\Models\MovimentacaoCaixa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovimentacaoCaixaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', Rule::in(['Entrada', 'Saida'])],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
            'valor_min' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'valor_max' => ['nullable', 'numeric', 'min:0', 'decimal:0,2', 'gte:valor_min'],
        ]);

        $movimentacoes = MovimentacaoCaixa::query()->with(['pagamento', 'user'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('descricao', 'like', "%{$term}%")
                        ->orWhere('forma_pagamento', 'like', "%{$term}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['tipo'] ?? null, fn ($query, string $tipo) => $query->where('tipo', $tipo))
            ->when($filters['de'] ?? null, fn ($query, string $date) => $query->whereDate('data_movimento', '>=', $date))
            ->when($filters['ate'] ?? null, fn ($query, string $date) => $query->whereDate('data_movimento', '<=', $date))
            ->when(isset($filters['valor_min']), fn ($query) => $query->where('valor', '>=', $filters['valor_min']))
            ->when(isset($filters['valor_max']), fn ($query) => $query->where('valor', '<=', $filters['valor_max']))
            ->latest('data_movimento')
            ->paginate(20)
            ->withQueryString();
        $totalEntradas = MovimentacaoCaixa::where('tipo', 'Entrada')->sum('valor');
        $totalSaidas = MovimentacaoCaixa::where('tipo', 'Saida')->sum('valor');

        return view('caixa.index', compact('movimentacoes', 'totalEntradas', 'totalSaidas'));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'descricao' => ['required', 'string', 'max:180'],
            'valor' => ['required', 'numeric', 'gt:0', 'max:99999999.99', 'decimal:0,2'],
            'forma_pagamento' => ['nullable', 'string', 'max:30'],
        ]);

        MovimentacaoCaixa::create([
            ...$validated,
            'data_movimento' => now(),
            'tipo' => 'Saida',
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('caixa.index')->with('success', 'Despesa registrada no caixa.');
    }
}
