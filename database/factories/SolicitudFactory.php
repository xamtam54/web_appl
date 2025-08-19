<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
        use App\Models\Solicitud;
use App\Models\User;
use App\Models\TipoSolicitud;
use App\Models\MedioRecepcion;
use App\Models\EstadoSolicitud;
use Illuminate\Validation\Rules\Unique;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Solicitud>
 */
class SolicitudFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {


        return [
            'numero_radicado' => strtoupper(fake()->Unique()->bothify('SOL-####')),
            'tipo_solicitud_id' => TipoSolicitud::inRandomOrder()->value('id') ?? 1,
            'remitente' => fake()->name(),
            'asunto' => fake()->sentence(),
            'contenido' => fake()->paragraph(),
            'medio_recepcion_id' => MedioRecepcion::inRandomOrder()->value('id') ?? 1,
            'fecha_ingreso' => now()->subDays(rand(0,30)),
            'fecha_vencimiento' => now()->addDays(rand(1,30)),
            'usuario_id' => User::inRandomOrder()->value('id') ?? 1,
            'estado_id' => EstadoSolicitud::inRandomOrder()->value('id') ?? 1,
            'completada' => fake()->boolean(30),
        ];
    }
}
