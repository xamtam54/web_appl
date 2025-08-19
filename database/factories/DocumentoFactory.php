<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
        use App\Models\Documento;
        use App\Models\Solicitud;
        use App\Models\Mensaje;
        use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Documento>
 */
class DocumentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {


        return [
            'nombre' => fake()->word() . '.pdf',
            'ruta' => 'storage/documentos/' . fake()->uuid() . '.pdf',
            'tipo' => 'application/pdf',
            'tamano_mb' => fake()->randomFloat(2, 0.1, 5),
            'solicitud_id' => Solicitud::inRandomOrder()->value('id'),
            'mensaje_id' => Mensaje::inRandomOrder()->value('id'),
            'editor_id' => User::inRandomOrder()->value('id'),
        ];
    }
}
