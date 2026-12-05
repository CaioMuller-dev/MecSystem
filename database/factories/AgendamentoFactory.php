<?php

namespace Database\Factories;

use App\Models\Agendamento;
use App\Models\Funcionario;
use App\Models\Veiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agendamento>
 */
class AgendamentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-15 days', '+30 days');

        return [
            'data_hora_inicio' => $inicio,
            'data_hora_fim' => (clone $inicio)->modify('+1 hour'),
            'status' => fake()->randomElement(['Agendado', 'Confirmado', 'Concluido', 'Cancelado']),
            'veiculo_id' => Veiculo::factory(),
            'mecanico_id' => Funcionario::factory(),
        ];
    }
}
