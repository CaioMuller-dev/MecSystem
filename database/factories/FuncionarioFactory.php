<?php

namespace Database\Factories;

use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Funcionario>
 */
class FuncionarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'cargo' => fake()->randomElement(['Mecânico', 'Eletricista automotivo', 'Atendente', 'Gerente']),
            'cpf' => fake()->unique()->numerify('###########'),
            'telefone' => fake()->phoneNumber(),
            'ativo' => true,
        ];
    }
}
