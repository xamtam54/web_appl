<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MedioRecepcion;

class MedioRecepcionesSeeder extends Seeder
{
    public function run(): void
    {
        $medios = [
            ['nombre' => 'Portal web'],
            ['nombre' => 'Correo electrónico'],
            ['nombre' => 'Integración ERP'],
            ['nombre' => 'WhatsApp'],
            ['nombre' => 'Punto físico'],
        ];

        foreach ($medios as $medio) {
            MedioRecepcion::firstOrCreate(
                ['nombre' => $medio['nombre']],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
