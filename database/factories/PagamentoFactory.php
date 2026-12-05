<?php

namespace Database\Factories;

use App\Models\OrdemServico;
use App\Models\Pagamento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pagamento>
 */
class PagamentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data_pagamento' => fake()->dateTimeBetween('-30 days', 'now'),
            'valor' => fake()->randomFloat(2, 50, 1500),
            'forma_pagamento' => fake()->randomElement(['Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito', 'Transferência']),
            'status' => 'Confirmado',
            'referencia' => null,
            'ordem_servico_id' => OrdemServico::factory(),
            'user_id' => User::factory(),
        ];
    }
}
