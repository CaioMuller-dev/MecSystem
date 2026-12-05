<?php

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\MovimentacaoCaixa;
use App\Models\MovimentacaoEstoque;
use App\Models\OrdemServico;
use App\Models\OsItemProduto;
use App\Models\OsItemServico;
use App\Models\Produto;
use App\Models\Servico;
use App\Models\User;
use App\Models\Veiculo;

function createVehicleForWorkflow(): Veiculo
{
    $client = Cliente::create(['nome' => 'Cliente de teste']);

    return Veiculo::create([
        'placa' => 'ABC1234',
        'modelo' => 'Carro de teste',
        'cliente_id' => $client->id,
    ]);
}

function createProductForWorkflow(float $stock = 0, string $unit = 'unidade'): Produto
{
    $category = Categoria::factory()->create();

    return Produto::create([
        'descricao' => 'Filtro de teste',
        'unidade' => $unit,
        'preco_custo' => 5,
        'preco_venda' => 12,
        'quantidade_estoque' => $stock,
        'estoque_minimo' => 1,
        'categoria_id' => $category->id,
    ]);
}

test('guests cannot access business modules', function () {
    $this->get(route('clientes.index'))->assertRedirect(route('login'));
    $this->get(route('ordens-servico.index'))->assertRedirect(route('login'));
    $this->get(route('caixa.index'))->assertRedirect(route('login'));
});

test('starting a work order checks stock and records its consumption', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $vehicle = createVehicleForWorkflow();
    $product = createProductForWorkflow(2);

    $this->post(route('ordens-servico.store'), [
        'veiculo_id' => $vehicle->id,
        'observacoes' => 'Trocar o filtro',
        'status' => 'Concluida',
        'user_abertura_id' => 999,
    ])->assertRedirect();

    $order = OrdemServico::firstOrFail();
    expect($order->status)->toBe('Orcamento')
        ->and($order->user_abertura_id)->toBe($user->id);

    $this->post(route('ordens-servico.add-product', $order), [
        'produto_id' => $product->id,
        'quantidade' => 3,
    ])->assertRedirect();

    $this->from(route('ordens-servico.show', $order))
        ->post(route('ordens-servico.start', $order))
        ->assertRedirect(route('ordens-servico.show', $order))
        ->assertSessionHasErrors('estoque');

    expect((float) $product->fresh()->quantidade_estoque)->toBe(2.0)
        ->and(MovimentacaoEstoque::count())->toBe(0)
        ->and($order->fresh()->status)->toBe('Orcamento');

    $product->update(['quantidade_estoque' => 5]);

    $this->post(route('ordens-servico.start', $order))
        ->assertRedirect(route('ordens-servico.show', $order));

    expect((float) $product->fresh()->quantidade_estoque)->toBe(2.0)
        ->and($order->fresh()->status)->toBe('Em andamento');

    $this->assertDatabaseHas('movimentacao_estoques', [
        'produto_id' => $product->id,
        'ordem_servico_id' => $order->id,
        'tipo' => 'saida',
        'quantidade' => 3,
        'user_id' => $user->id,
    ]);
});

test('confirmed order payments create matching cash entries and cannot overpay', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $vehicle = createVehicleForWorkflow();
    $product = createProductForWorkflow(5);

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $vehicle->id])->assertRedirect();
    $order = OrdemServico::firstOrFail();
    $this->post(route('ordens-servico.add-product', $order), ['produto_id' => $product->id, 'quantidade' => 3])->assertRedirect();
    $this->post(route('ordens-servico.start', $order))->assertRedirect();

    $this->post(route('ordens-servico.add-payment', $order), [
        'valor' => 15,
        'forma_pagamento' => 'Pix',
        'user_id' => 999,
        'status' => 'Pendente',
    ])->assertRedirect();

    $this->assertDatabaseHas('pagamentos', [
        'ordem_servico_id' => $order->id,
        'valor' => 15,
        'status' => 'Confirmado',
        'user_id' => $user->id,
    ]);
    $this->assertDatabaseHas('movimentacao_caixas', [
        'tipo' => 'Entrada',
        'valor' => 15,
        'user_id' => $user->id,
    ]);
    expect(MovimentacaoCaixa::count())->toBe(1);

    $this->from(route('ordens-servico.show', $order))
        ->post(route('ordens-servico.add-payment', $order), [
            'valor' => 22,
            'forma_pagamento' => 'Pix',
        ])
        ->assertRedirect(route('ordens-servico.show', $order))
        ->assertSessionHasErrors('valor');

    expect(MovimentacaoCaixa::count())->toBe(1);
});

test('indivisible products reject fractional order quantities', function () {
    $this->actingAs(User::factory()->create());
    $vehicle = createVehicleForWorkflow();
    $product = createProductForWorkflow(5, 'unidade');

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $vehicle->id])->assertRedirect();
    $order = OrdemServico::firstOrFail();

    $this->from(route('ordens-servico.show', $order))
        ->post(route('ordens-servico.add-product', $order), [
            'produto_id' => $product->id,
            'quantidade' => 0.5,
        ])
        ->assertRedirect(route('ordens-servico.show', $order))
        ->assertSessionHasErrors('quantidade');

    expect(OsItemProduto::query()->where('ordem_servico_id', $order->id)->exists())->toBeFalse();
});

test('fractional units allow decimal order quantities', function () {
    $this->actingAs(User::factory()->create());
    $vehicle = createVehicleForWorkflow();
    $product = createProductForWorkflow(5, 'litro');

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $vehicle->id])->assertRedirect();
    $order = OrdemServico::firstOrFail();

    $this->post(route('ordens-servico.add-product', $order), [
        'produto_id' => $product->id,
        'quantidade' => 0.5,
    ])->assertRedirect(route('ordens-servico.show', $order));

    $this->assertDatabaseHas('os_item_produtos', [
        'ordem_servico_id' => $order->id,
        'produto_id' => $product->id,
        'quantidade' => 0.5,
    ]);
});

test('service order quantities must be whole numbers', function () {
    $this->actingAs(User::factory()->create());
    $vehicle = createVehicleForWorkflow();
    $service = Servico::factory()->create();

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $vehicle->id])->assertRedirect();
    $order = OrdemServico::firstOrFail();

    $this->from(route('ordens-servico.show', $order))
        ->post(route('ordens-servico.add-service', $order), [
            'servico_id' => $service->id,
            'quantidade' => 0.5,
        ])
        ->assertRedirect(route('ordens-servico.show', $order))
        ->assertSessionHasErrors('quantidade');

    expect(OsItemServico::query()->where('ordem_servico_id', $order->id)->exists())->toBeFalse();
});

test('work orders can be filtered by vehicle, status and total value', function () {
    $this->actingAs(User::factory()->create());
    $vehicle = createVehicleForWorkflow();
    $otherVehicle = Veiculo::create([
        'placa' => 'ZZZ0000',
        'modelo' => 'Outro veículo',
        'cliente_id' => Cliente::factory()->create()->id,
    ]);
    $service = Servico::factory()->create(['preco_base' => 55]);

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $vehicle->id])->assertRedirect();
    $matchingOrder = OrdemServico::query()->where('veiculo_id', $vehicle->id)->firstOrFail();
    $this->post(route('ordens-servico.add-service', $matchingOrder), [
        'servico_id' => $service->id,
        'quantidade' => 1,
    ])->assertRedirect();
    $this->assertDatabaseHas('os_item_servicos', [
        'ordem_servico_id' => $matchingOrder->id,
        'servico_id' => $service->id,
        'preco_aplicado' => 55,
    ]);

    $this->post(route('ordens-servico.store'), ['veiculo_id' => $otherVehicle->id])->assertRedirect();
    $otherOrder = OrdemServico::query()->where('veiculo_id', $otherVehicle->id)->firstOrFail();

    $response = $this->get(route('ordens-servico.index', [
        'q' => 'ABC1234',
        'status' => 'Orcamento',
        'valor_min' => '55.00',
        'valor_max' => '55.00',
    ]));

    $response->assertOk();
    expect($response->viewData('ordensServico')->total())->toBe(1)
        ->and($response->viewData('ordensServico')->first()->id)->toBe($matchingOrder->id)
        ->and($response->viewData('ordensServico')->first()->id)->not->toBe($otherOrder->id);
});
