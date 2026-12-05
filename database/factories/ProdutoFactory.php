<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $precoCusto = fake()->randomFloat(2, 8, 500);
        $descricao = fake()->randomElement([
            'Óleo para motor', 'Filtro de óleo', 'Filtro de ar', 'Pastilha de freio',
            'Fluido de freio', 'Vela de ignição', 'Correia dentada', 'Aditivo de radiador',
            'Lâmpada automotiva', 'Amortecedor',
        ]);
        $unidade = $descricao === 'Fluido de freio' ? 'litro' : 'unidade';

        return [
            'codigo_barras' => fake()->unique()->ean13(),
            'descricao' => $descricao.' '.fake()->bothify('###'),
            'unidade' => $unidade,
            'preco_custo' => $precoCusto,
            'preco_venda' => round($precoCusto * fake()->randomFloat(2, 1.2, 1.8), 2),
            'quantidade_estoque' => $unidade === 'litro' ? fake()->randomFloat(2, 5, 80) : fake()->numberBetween(5, 80),
            'estoque_minimo' => $unidade === 'litro' ? fake()->randomFloat(2, 2, 10) : fake()->numberBetween(2, 10),
            'categoria_id' => Categoria::factory(),
        ];
    }
}
