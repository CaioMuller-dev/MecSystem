<?php

namespace Database\Factories;

use App\Models\MovimentacaoCaixa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimentacaoCaixa>
 */
class MovimentacaoCaixaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data_movimento' => fake()->dateTimeBetween('-90 days', 'now'),
            'tipo' => 'Saida',
            'descricao' => fake()->randomElement([
                'Compra de materiais', 'Conta de energia', 'Material de limpeza',
                'Despesa administrativa', 'Serviço terceirizado',
            ]),
            'valor' => fake()->randomFloat(2, 30, 900),
            'forma_pagamento' => fake()->randomElement(['Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito', 'Transferência']),
            'pagamento_id' => null,
            'user_id' => User::factory(),
        ];
    }
}
