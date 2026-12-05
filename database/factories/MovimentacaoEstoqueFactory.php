<?php

namespace Database\Factories;

use App\Models\MovimentacaoEstoque;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimentacaoEstoque>
 */
class MovimentacaoEstoqueFactory extends Factory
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
            'tipo' => 'entrada',
            'quantidade' => fake()->randomFloat(2, 1, 50),
            'custo_unitario' => fake()->randomFloat(2, 8, 500),
            'observacao' => fake()->sentence(),
            'produto_id' => Produto::factory(),
            'ordem_servico_id' => null,
            'user_id' => User::factory(),
        ];
    }
}
