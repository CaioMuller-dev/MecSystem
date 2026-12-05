<?php

namespace Database\Factories;

use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servico>
 */
class ServicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->randomElement([
                'Troca de óleo', 'Revisão preventiva', 'Alinhamento', 'Balanceamento',
                'Diagnóstico eletrônico', 'Reparo no sistema de freios', 'Revisão da suspensão',
                'Troca de correia', 'Limpeza do sistema de arrefecimento', 'Revisão elétrica',
                'Troca de embreagem', 'Higienização do ar-condicionado',
            ]),
            'preco_base' => fake()->randomFloat(2, 80, 1200),
            'tempo_estimado_min' => fake()->numberBetween(30, 360),
            'ativo' => true,
        ];
    }
}
