<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Solicitud;
use App\Models\Mensaje;
use App\Models\Documento;
use App\Models\ParticipacionChat;
use App\Models\TipoSolicitud;
use App\Models\MedioRecepcion;
use App\Models\EstadoSolicitud;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Crear usuarios
        $usuarios = User::factory()->count(5)->create();

        // 3️⃣ Crear solicitudes con mensajes y documentos
        Solicitud::factory()->count(10)->create()->each(function ($solicitud) use ($usuarios) {

            // Crear mensajes
            $mensajes = Mensaje::factory()->count(rand(3, 8))->create([
                'solicitud_id' => $solicitud->id,
                'remitente_id' => $usuarios->random()->id,
            ]);

            // Crear documentos para algunos mensajes
            foreach ($mensajes->take(rand(1, 3)) as $mensaje) {
                Documento::factory()->count(rand(1, 2))->create([
                    'solicitud_id' => $solicitud->id,
                    'mensaje_id' => $mensaje->id,
                    'editor_id' => $mensaje->remitente_id,
                ]);
            }

            // Crear participaciones de chat
            $numParticipantes = rand(1, $usuarios->count());
            $participantes = $usuarios->random($numParticipantes);

            foreach ($participantes as $user) {
                ParticipacionChat::factory()->create([
                    'solicitud_id' => $solicitud->id,
                    'usuario_id' => $user->id,
                ]);
            }
        });
    }
}
