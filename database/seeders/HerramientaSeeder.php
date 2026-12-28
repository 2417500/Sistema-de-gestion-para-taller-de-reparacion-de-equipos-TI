<?php

namespace Database\Seeders;

use App\Models\Herramienta;
use Illuminate\Database\Seeder;

class HerramientaSeeder extends Seeder
{
    public function run(): void
    {
        $unidades = [
            // Pastas térmicas (PT-001 ya en 'medio' para probar que se asigna primero)
            ['numero_serie' => 'PT-001', 'nombre' => 'Pasta térmica', 'marca' => 'Arctic', 'modelo' => 'MX-4', 'tipo' => 'consumible', 'nivel_actual' => 'medio'],
            ['numero_serie' => 'PT-002', 'nombre' => 'Pasta térmica', 'marca' => 'Arctic', 'modelo' => 'MX-4', 'tipo' => 'consumible', 'nivel_actual' => 'lleno'],
            ['numero_serie' => 'PT-003', 'nombre' => 'Pasta térmica', 'marca' => 'Arctic', 'modelo' => 'MX-4', 'tipo' => 'consumible', 'nivel_actual' => 'lleno'],

            // Aires comprimidos
            ['numero_serie' => 'AIR-001', 'nombre' => 'Aire comprimido', 'marca' => 'Steren', 'modelo' => 'LIM-400', 'tipo' => 'consumible', 'nivel_actual' => 'lleno'],
            ['numero_serie' => 'AIR-002', 'nombre' => 'Aire comprimido', 'marca' => 'Steren', 'modelo' => 'LIM-400', 'tipo' => 'consumible', 'nivel_actual' => 'medio'],

            // Herramienta reutilizable
            ['numero_serie' => 'MUL-001', 'nombre' => 'Multímetro digital', 'marca' => 'Steren', 'modelo' => 'MUL-285', 'tipo' => 'herramienta', 'nivel_actual' => 'bueno'],
        ];

        foreach ($unidades as $u) {
            Herramienta::updateOrCreate(
                ['numero_serie' => $u['numero_serie']],
                array_merge($u, [
                    'estado_inventario' => 'disponible',
                    'stock_total'       => 1,
                    'stock_disponible'  => 1,
                ])
            );
        }
    }
}