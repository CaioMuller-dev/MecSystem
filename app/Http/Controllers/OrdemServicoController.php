<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\MovimentacaoCaixa;
use App\Models\MovimentacaoEstoque;
use App\Models\OrdemServico;
use App\Models\OsItemProduto;
use App\Models\OsItemServico;
use App\Models\Pagamento;
use App\Models\Produto;
use App\Models\Servico;
use App\Models\Veiculo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrdemServicoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['Orcamento', 'Em andamento', 'Concluida', 'Cancelada'])],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
            'valor_min' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'valor_max' => ['nullable', 'numeric', 'min:0', 'decimal:0,2', 'gte:valor_min'],
        ]);

        $ordensServico = OrdemServico::query()->with(['veiculo.cliente', 'mecanico', 'itensProduto', 'itensServico'])
            ->withCount(['itensProduto', 'itensServico'])
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('ordem_servicos.id', 'like', "%{$term}%")
                        ->orWhere('status', 'like', "%{$term}%")
                        ->orWhereHas('veiculo', function ($veiculo) use ($term): void {
                            $veiculo->where('placa', 'like', "%{$term}%")
                                ->orWhere('modelo', 'like', "%{$term}%")
                                ->orWhere('marca', 'like', "%{$term}%")
                                ->orWhereHas('cliente', fn ($cliente) => $cliente->where('nome', 'like', "%{$term}%"));
                        })
                        ->orWhereHas('mecanico', fn ($mecanico) => $mecanico->where('nome', 'like', "%{$term}%"))
                        ->orWhereHas('userAbertura', fn ($user) => $user->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['de'] ?? null, fn ($query, string $date) => $query->whereDate('data_abertura', '>=', $date))
            ->when($filters['ate'] ?? null, fn ($query, string $date) => $query->whereDate('data_abertura', '<=', $date))
            ->when(isset($filters['valor_min']), fn ($query) => $query->whereRaw('CAST('.$this->orderTotalSql().' AS DECIMAL(12, 2)) >= ?', [$filters['valor_min']]))
            ->when(isset($filters['valor_max']), fn ($query) => $query->whereRaw('CAST('.$this->orderTotalSql().' AS DECIMAL(12, 2)) <= ?', [$filters['valor_max']]))
            ->latest('data_abertura')
            ->paginate(15)
            ->withQueryString();

        return view('ordens-servico.index', compact('ordensServico'));
    }

    public function create(): View
    {
        return view('ordens-servico.create', [
            'veiculos' => Veiculo::with('cliente')->orderBy('placa')->get(),
            'mecanicos' => Funcionario::where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'veiculo_id' => ['required', 'exists:veiculos,id'],
            'mecanico_id' => ['nullable', 'exists:funcionarios,id'],
            'observacoes' => ['nullable', 'string', 'max:5000'],
        ]);

        $ordemServico = OrdemServico::create([
            ...$validated,
            'status' => 'Orcamento',
            'desconto' => 0,
            'user_abertura_id' => $request->user()->id,
        ]);

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Orçamento criado. Adicione os serviços e produtos antes de iniciar o trabalho.');
    }

    public function show(OrdemServico $ordemServico): View
    {
        $ordemServico->load([
            'veiculo.cliente',
            'mecanico',
            'userAbertura',
            'itensProduto.produto',
            'itensServico.servico',
            'pagamentos.user',
            'movimentacoesEstoque.produto',
        ]);

        $totalCentavos = $this->orderTotalInCents($ordemServico);
        $valorPagoCentavos = $ordemServico->pagamentos
            ->where('status', 'Confirmado')
            ->sum(fn (Pagamento $pagamento): int => $this->moneyToCents($pagamento->valor));

        return view('ordens-servico.show', [
            'ordemServico' => $ordemServico,
            'produtos' => Produto::orderBy('descricao')->get(),
            'servicos' => Servico::where('ativo', true)->orderBy('nome')->get(),
            'mecanicos' => Funcionario::where('ativo', true)->orderBy('nome')->get(),
            'totalCentavos' => $totalCentavos,
            'valorPagoCentavos' => $valorPagoCentavos,
            'saldoCentavos' => max(0, $totalCentavos - $valorPagoCentavos),
        ]);
    }

    public function addProduct(Request $request, OrdemServico $ordemServico): RedirectResponse
    {
        $this->ensureBudgetCanBeEdited($ordemServico);

        $productSelection = $request->validate([
            'produto_id' => ['required', 'exists:produtos,id'],
        ]);
        $produto = Produto::findOrFail($productSelection['produto_id']);
        $quantity = $request->validate([
            'quantidade' => [
                'required', 'numeric', 'gt:0',
                $produto->aceitaFracao() ? 'decimal:0,2' : 'integer',
            ],
        ])['quantidade'];

        OsItemProduto::create([
            'ordem_servico_id' => $ordemServico->id,
            'produto_id' => $produto->id,
            'quantidade' => $quantity,
            'preco_unitario' => $produto->preco_venda,
        ]);

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Produto adicionado ao orçamento.');
    }

    public function addService(Request $request, OrdemServico $ordemServico): RedirectResponse
    {
        $this->ensureBudgetCanBeEdited($ordemServico);

        $validated = $request->validate([
            'servico_id' => ['required', 'exists:servicos,id'],
            'mecanico_id' => ['nullable', 'exists:funcionarios,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
        ]);
        $servico = Servico::where('ativo', true)->findOrFail($validated['servico_id']);

        OsItemServico::create([
            'ordem_servico_id' => $ordemServico->id,
            'servico_id' => $servico->id,
            'mecanico_id' => $validated['mecanico_id'] ?? null,
            'quantidade' => $validated['quantidade'],
            'preco_aplicado' => $servico->preco_base,
        ]);

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Serviço adicionado ao orçamento.');
    }

    public function removeProduct(OrdemServico $ordemServico, OsItemProduto $item): RedirectResponse
    {
        $this->ensureBudgetCanBeEdited($ordemServico);
        $ordemServico->itensProduto()->findOrFail($item->id)->delete();

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Produto removido do orçamento.');
    }

    public function removeService(OrdemServico $ordemServico, OsItemServico $item): RedirectResponse
    {
        $this->ensureBudgetCanBeEdited($ordemServico);
        $ordemServico->itensServico()->findOrFail($item->id)->delete();

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Serviço removido do orçamento.');
    }

    public function start(OrdemServico $ordemServico): RedirectResponse
    {
        DB::transaction(function () use ($ordemServico): void {
            $lockedOrder = OrdemServico::query()->lockForUpdate()->findOrFail($ordemServico->id);
            $this->ensureBudgetCanBeEdited($lockedOrder);

            $productItems = $lockedOrder->itensProduto()->with('produto')->get();
            $hasServices = $lockedOrder->itensServico()->exists();

            if ($productItems->isEmpty() && ! $hasServices) {
                throw ValidationException::withMessages([
                    'ordemServico' => 'Adicione ao menos um serviço ou produto antes de iniciar a ordem.',
                ]);
            }

            foreach ($productItems as $item) {
                $produto = Produto::query()->lockForUpdate()->findOrFail($item->produto_id);
                $quantidadeNecessaria = (float) $item->quantidade;
                $quantidadeDisponivel = (float) $produto->quantidade_estoque;

                if ($quantidadeDisponivel + 0.00001 < $quantidadeNecessaria) {
                    throw ValidationException::withMessages([
                        'estoque' => "Estoque insuficiente para {$produto->descricao}. Disponível: {$produto->quantidade_estoque}.",
                    ]);
                }

                $produto->decrement('quantidade_estoque', $item->quantidade);

                MovimentacaoEstoque::create([
                    'produto_id' => $produto->id,
                    'data_movimento' => now(),
                    'tipo' => 'saida',
                    'quantidade' => $item->quantidade,
                    'custo_unitario' => $produto->preco_custo,
                    'ordem_servico_id' => $lockedOrder->id,
                    'user_id' => auth()->id(),
                    'observacao' => "Consumo na ordem de serviço #{$lockedOrder->id}",
                ]);
            }

            $lockedOrder->update([
                'status' => 'Em andamento',
                'data_inicio_real' => now(),
            ]);
        });

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Ordem iniciada; as peças foram baixadas do estoque.');
    }

    public function complete(OrdemServico $ordemServico): RedirectResponse
    {
        if ($ordemServico->status !== 'Em andamento') {
            return redirect()->route('ordens-servico.show', $ordemServico)
                ->with('error', 'Somente uma ordem em andamento pode ser concluída.');
        }

        $ordemServico->update([
            'status' => 'Concluida',
            'data_fim_real' => now(),
        ]);

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Ordem de serviço concluída.');
    }

    public function cancel(OrdemServico $ordemServico): RedirectResponse
    {
        if ($ordemServico->status !== 'Orcamento') {
            return redirect()->route('ordens-servico.show', $ordemServico)
                ->with('error', 'Só é possível cancelar uma ordem que ainda está como orçamento.');
        }

        $ordemServico->update(['status' => 'Cancelada']);

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Orçamento cancelado.');
    }

    public function addPayment(Request $request, OrdemServico $ordemServico): RedirectResponse
    {
        $validated = $request->validate([
            'valor' => ['required', 'numeric', 'gt:0', 'max:99999999.99', 'decimal:0,2'],
            'forma_pagamento' => ['required', Rule::in(['Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito', 'Transferência', 'Outro'])],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($ordemServico, $validated): void {
            $lockedOrder = OrdemServico::query()
                ->with(['itensProduto', 'itensServico'])
                ->lockForUpdate()
                ->findOrFail($ordemServico->id);

            if (! in_array($lockedOrder->status, ['Em andamento', 'Concluida'], true)) {
                throw ValidationException::withMessages([
                    'ordemServico' => 'O pagamento só pode ser registrado depois que o serviço for iniciado.',
                ]);
            }

            $totalCentavos = $this->orderTotalInCents($lockedOrder);
            $pagoCentavos = $lockedOrder->pagamentos()
                ->where('status', 'Confirmado')
                ->get(['valor'])
                ->sum(fn (Pagamento $pagamento): int => $this->moneyToCents($pagamento->valor));
            $valorCentavos = $this->moneyToCents($validated['valor']);

            if ($valorCentavos > max(0, $totalCentavos - $pagoCentavos)) {
                throw ValidationException::withMessages([
                    'valor' => 'O valor excede o saldo pendente desta ordem.',
                ]);
            }

            $pagamento = Pagamento::create([
                'ordem_servico_id' => $lockedOrder->id,
                'data_pagamento' => now(),
                'valor' => $validated['valor'],
                'forma_pagamento' => $validated['forma_pagamento'],
                'status' => 'Confirmado',
                'referencia' => $validated['referencia'] ?? null,
                'user_id' => auth()->id(),
            ]);

            MovimentacaoCaixa::create([
                'data_movimento' => now(),
                'tipo' => 'Entrada',
                'descricao' => "Pagamento da ordem de serviço #{$lockedOrder->id}",
                'valor' => $validated['valor'],
                'forma_pagamento' => $validated['forma_pagamento'],
                'pagamento_id' => $pagamento->id,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('ordens-servico.show', $ordemServico)
            ->with('success', 'Pagamento registrado e lançado no caixa.');
    }

    private function ensureBudgetCanBeEdited(OrdemServico $ordemServico): void
    {
        if ($ordemServico->status !== 'Orcamento') {
            throw ValidationException::withMessages([
                'ordemServico' => 'Os itens só podem ser alterados enquanto a ordem estiver como orçamento.',
            ]);
        }
    }

    private function orderTotalInCents(OrdemServico $ordemServico): int
    {
        $products = $ordemServico->itensProduto->sum(
            fn (OsItemProduto $item): int => (int) round((float) $item->quantidade * (float) $item->preco_unitario * 100),
        );
        $services = $ordemServico->itensServico->sum(
            fn (OsItemServico $item): int => (int) round((float) $item->quantidade * (float) $item->preco_aplicado * 100),
        );

        return max(0, $products + $services - $this->moneyToCents($ordemServico->desconto));
    }

    private function orderTotalSql(): string
    {
        return '(COALESCE((SELECT SUM(quantidade * preco_unitario) FROM os_item_produtos WHERE os_item_produtos.ordem_servico_id = ordem_servicos.id), 0) + COALESCE((SELECT SUM(quantidade * preco_aplicado) FROM os_item_servicos WHERE os_item_servicos.ordem_servico_id = ordem_servicos.id), 0) - ordem_servicos.desconto)';
    }

    private function moneyToCents(string|int|float|null $value): int
    {
        return (int) round((float) $value * 100);
    }
}
