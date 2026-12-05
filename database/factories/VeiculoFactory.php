<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Veiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Veiculo>
 */
class VeiculoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'placa' => fake()->unique()->regexify('[A-Z]{3}[0-9][A-Z0-9][0-9]{2}'),
            'modelo' => fake()->randomElement(['Civic', 'Corolla', 'Onix', 'HB20', 'Gol', 'Argo', 'Ranger', 'Compass']),
            'marca' => fake()->randomElement(['Honda', 'Toyota', 'Chevrolet', 'Hyundai', 'Volkswagen', 'Fiat', 'Ford', 'Jeep']),
            'ano' => fake()->numberBetween(2005, (int) date('Y')),
            'cor' => fake()->safeColorName(),
            'cliente_id' => Cliente::factory(),
        ];
    }
}
