<?php

namespace Database\Factories;

use App\Models\ParticipacionChat;
use App\Models\Solicitud;
use App\Models\User;
use App\Models\Grupo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ParticipacionChat>
 */
class ParticipacionChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        protected $model = ParticipacionChat::class;

    public function definition(): array
    {
        // Obtenemos un usuario y una solicitud aleatoria
        $usuario = User::inRandomOrder()->first();
        $solicitud = Solicitud::inRandomOrder()->first();

        // Si manejas grupos opcionales:
        $grupoId = null;
        if ($this->faker->boolean(30)) { // 30% de probabilidad de que sea por grupo
            $grupoId = Grupo::inRandomOrder()->value('id');
        }

        return [
            'solicitud_id' => $solicitud?->id ?? Solicitud::factory(),
            'usuario_id' => $usuario?->id ?? User::factory(),
            'grupo_id' => $grupoId, // nullable
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
