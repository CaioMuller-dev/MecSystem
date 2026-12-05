<?php

namespace Database\Factories;

use App\Models\Funcionario;
use App\Models\OrdemServico;
use App\Models\OsItemServico;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OsItemServico>
 */
class OsItemServicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quantidade' => 1,
            'preco_aplicado' => fake()->randomFloat(2, 80, 1200),
            'ordem_servico_id' => OrdemServico::factory(),
            'servico_id' => Servico::factory(),
            'mecanico_id' => Funcionario::factory(),
        ];
    }
}
