<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Mensaje;
use App\Models\Solicitud;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mensaje>
 */
class MensajeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'solicitud_id' => Solicitud::inRandomOrder()->value('id') ?? 1,
            'remitente_id' => User::inRandomOrder()->value('id') ?? 1,
            'contenido' => fake()->sentence(),
            'destacado' => fake()->boolean(10),
        ];
    }
}
