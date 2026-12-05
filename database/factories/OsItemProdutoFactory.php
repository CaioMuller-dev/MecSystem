<?php

namespace Database\Factories;

use App\Models\OrdemServico;
use App\Models\OsItemProduto;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OsItemProduto>
 */
class OsItemProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quantidade' => fake()->randomFloat(2, 1, 4),
            'preco_unitario' => fake()->randomFloat(2, 15, 600),
            'ordem_servico_id' => OrdemServico::factory(),
            'produto_id' => Produto::factory(),
        ];
    }
}
