<?php

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\Categoria;
use App\Models\Cidade;
use App\Models\Cliente;
use App\Models\Estado;
use App\Models\Funcionario;
use App\Models\MovimentacaoCaixa;
use App\Models\MovimentacaoEstoque;
use App\Models\OrdemServico;
use App\Models\OsItemProduto;
use App\Models\OsItemServico;
use App\Models\Produto;
use App\Models\Servico;
use App\Models\User;
use App\Models\Veiculo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class WorkshopDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->first();

        if (! $user) {
            $this->command?->warn('Crie a conta inicial pela tela de cadastro e rode db:seed novamente para incluir OS, estoque e caixa.');

            return;
        }

        while (Estado::count() < 5) {
            Estado::factory()->create();
        }

        while (Cidade::count() < 10) {
            Cidade::factory()->create([
                'estado_id' => Estado::query()->inRandomOrder()->value('id'),
            ]);
        }

        while (Categoria::count() < 6) {
            Categoria::factory()->create();
        }

        while (Funcionario::count() < 6) {
            Funcionario::factory()->create();
        }

        while (Cliente::count() < 12) {
            Cliente::factory()->create([
                'cidade_id' => Cidade::query()->inRandomOrder()->value('id'),
            ]);
        }

        foreach (Cliente::query()->get() as $cliente) {
            if (! $cliente->veiculos()->exists()) {
                Veiculo::factory()->create(['cliente_id' => $cliente->id]);
            }
        }

        while (Veiculo::count() < 18) {
            Veiculo::factory()->create([
                'cliente_id' => Cliente::query()->inRandomOrder()->value('id'),
            ]);
        }

        while (Produto::count() < 25) {
            $produto = Produto::factory()->create([
                'categoria_id' => Categoria::query()->inRandomOrder()->value('id'),
            ]);

            MovimentacaoEstoque::factory()->create([
                'produto_id' => $produto->id,
                'quantidade' => $produto->quantidade_estoque,
                'custo_unitario' => $produto->preco_custo,
                'user_id' => $user->id,
                'observacao' => 'Estoque inicial de demonstração',
            ]);
        }

        while (Servico::count() < 10) {
            Servico::factory()->create();
        }

        while (Agendamento::count() < 16) {
            $inicio = Carbon::instance(fake()->dateTimeBetween('+1 day', '+30 days'));

            Agendamento::factory()->create([
                'data_hora_inicio' => $inicio,
                'data_hora_fim' => $inicio->copy()->addHour(),
                'status' => fake()->randomElement(['Agendado', 'Confirmado']),
                'veiculo_id' => Veiculo::query()->inRandomOrder()->value('id'),
                'mecanico_id' => Funcionario::query()->where('ativo', true)->inRandomOrder()->value('id'),
            ]);
        }

        while (OrdemServico::count() < 10) {
            $ordemServico = OrdemServico::factory()->create([
                'veiculo_id' => Veiculo::query()->inRandomOrder()->value('id'),
                'mecanico_id' => Funcionario::query()->where('ativo', true)->inRandomOrder()->value('id'),
                'user_abertura_id' => $user->id,
            ]);

            foreach (Produto::query()->inRandomOrder()->take(fake()->numberBetween(1, 3))->get() as $produto) {
                OsItemProduto::factory()->create([
                    'ordem_servico_id' => $ordemServico->id,
                    'produto_id' => $produto->id,
                    'preco_unitario' => $produto->preco_venda,
                ]);
            }

            foreach (Servico::query()->inRandomOrder()->take(fake()->numberBetween(1, 2))->get() as $servico) {
                OsItemServico::factory()->create([
                    'ordem_servico_id' => $ordemServico->id,
                    'servico_id' => $servico->id,
                    'mecanico_id' => $ordemServico->mecanico_id,
                    'preco_aplicado' => $servico->preco_base,
                ]);
            }
        }

        while (MovimentacaoCaixa::count() < 8) {
            MovimentacaoCaixa::factory()->create(['user_id' => $user->id]);
        }

        while ($this->completedDemoOrders()->count() < 5 || $this->cashBalance() < 1000) {
            if ($this->completedDemoOrders()->count() >= 50) {
                $this->command?->warn('Não foi possível atingir o saldo demonstrativo positivo com o limite de ordens definido.');

                break;
            }

            $this->createCompletedDemoOrder($user);
        }

        $this->command?->info(sprintf(
            'Dados fictícios do MecSystem criados. Saldo demonstrativo do caixa: R$ %s. Nenhum registro existente foi apagado.',
            number_format($this->cashBalance(), 2, ',', '.'),
        ));
    }

    private function createCompletedDemoOrder(User $user): void
    {
        $produto = Produto::query()
            ->where('quantidade_estoque', '>=', 1)
            ->inRandomOrder()
            ->firstOrFail();
        $servico = Servico::query()->inRandomOrder()->firstOrFail();
        $mecanicoId = Funcionario::query()->where('ativo', true)->inRandomOrder()->value('id');
        $concluidaEm = Carbon::instance(fake()->dateTimeBetween('-30 days', 'now'));
        $precoServico = max((float) $servico->preco_base, fake()->randomFloat(2, 600, 1500));

        $ordemServico = OrdemServico::factory()->create([
            'data_abertura' => $concluidaEm->copy()->subHours(4),
            'status' => 'Concluida',
            'observacoes' => 'Ordem de demonstração Faker: serviço concluído e pago.',
            'veiculo_id' => Veiculo::query()->inRandomOrder()->value('id'),
            'mecanico_id' => $mecanicoId,
            'user_abertura_id' => $user->id,
            'data_inicio_real' => $concluidaEm->copy()->subHours(3),
            'data_fim_real' => $concluidaEm,
        ]);

        OsItemProduto::factory()->create([
            'ordem_servico_id' => $ordemServico->id,
            'produto_id' => $produto->id,
            'quantidade' => 1,
            'preco_unitario' => $produto->preco_venda,
        ]);

        OsItemServico::factory()->create([
            'ordem_servico_id' => $ordemServico->id,
            'servico_id' => $servico->id,
            'mecanico_id' => $mecanicoId,
            'quantidade' => 1,
            'preco_aplicado' => $precoServico,
        ]);

        $produto->decrement('quantidade_estoque', 1);

        MovimentacaoEstoque::factory()->create([
            'data_movimento' => $concluidaEm,
            'tipo' => 'saida',
            'quantidade' => 1,
            'produto_id' => $produto->id,
            'ordem_servico_id' => $ordemServico->id,
            'user_id' => $user->id,
            'observacao' => 'Baixa da ordem de demonstração concluída',
        ]);

        $valorPago = round((float) $produto->preco_venda + $precoServico, 2);
        $formaPagamento = fake()->randomElement(['Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito', 'Transferência']);
        $pagamento = $ordemServico->pagamentos()->create([
            'data_pagamento' => $concluidaEm,
            'valor' => $valorPago,
            'forma_pagamento' => $formaPagamento,
            'status' => 'Confirmado',
            'referencia' => 'DEMO-'.$ordemServico->id,
            'user_id' => $user->id,
        ]);

        MovimentacaoCaixa::create([
            'data_movimento' => $concluidaEm,
            'tipo' => 'Entrada',
            'descricao' => "Pagamento da ordem de serviço #{$ordemServico->id}",
            'valor' => $valorPago,
            'forma_pagamento' => $formaPagamento,
            'pagamento_id' => $pagamento->id,
            'user_id' => $user->id,
        ]);
    }

    private function completedDemoOrders(): Builder
    {
        return OrdemServico::query()
            ->where('status', 'Concluida')
            ->where('observacoes', 'Ordem de demonstração Faker: serviço concluído e pago.');
    }

    private function cashBalance(): float
    {
        $entradas = (float) MovimentacaoCaixa::query()->where('tipo', 'Entrada')->sum('valor');
        $saidas = (float) MovimentacaoCaixa::query()->where('tipo', 'Saida')->sum('valor');

        return $entradas - $saidas;
    }
}
