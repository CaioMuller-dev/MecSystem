<?php

namespace Database\Factories;

use App\Models\Funcionario;
use App\Models\OrdemServico;
use App\Models\User;
use App\Models\Veiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrdemServico>
 */
class OrdemServicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data_abertura' => fake()->dateTimeBetween('-45 days', 'now'),
            'status' => 'Orcamento',
            'observacoes' => fake()->optional()->sentence(),
            'desconto' => 0,
            'veiculo_id' => Veiculo::factory(),
            'mecanico_id' => Funcionario::factory(),
            'user_abertura_id' => User::factory(),
            'data_inicio_real' => null,
            'data_fim_real' => null,
        ];
    }
}
