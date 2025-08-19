<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoSolicitud;

class TipoSolicitudesSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Orden de compra'],
            ['nombre' => 'Orden de servicio'],
            ['nombre' => 'Orden de mantenimiento'],
            ['nombre' => 'Orden de devolución'],
            ['nombre' => 'Cotización'],
        ];

        foreach ($tipos as $tipo) {
            TipoSolicitud::firstOrCreate(
                ['nombre' => $tipo['nombre']],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
