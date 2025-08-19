<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoSolicitud;

class EstadoSolicitudesSeeder extends Seeder
{
    public function run(): void
    {
        $estados = [
            ['nombre' => 'Pendiente', 'descripcion' => 'Orden creada, pendiente de aprobación'],
            ['nombre' => 'Aprobada', 'descripcion' => 'Orden aprobada, lista para ejecución'],
            ['nombre' => 'En ejecución', 'descripcion' => 'Orden en proceso de cumplimiento'],
            ['nombre' => 'Completada', 'descripcion' => 'Orden ejecutada y finalizada'],
            ['nombre' => 'Cancelada', 'descripcion' => 'Orden cancelada antes de ejecución'],
        ];

        foreach ($estados as $estado) {
            EstadoSolicitud::create($estado);
        }
    }
}
