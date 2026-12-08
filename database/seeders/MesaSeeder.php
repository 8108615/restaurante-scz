<?php

namespace Database\Seeders;

use App\Models\Mesa;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            ['numero' => 'Mesa 01', 'zona' => 'Salón Principal', 'capacidad' => 4],
            ['numero' => 'Mesa 02', 'zona' => 'Salón Principal', 'capacidad' => 4],
            ['numero' => 'Mesa 03', 'zona' => 'Salón Principal', 'capacidad' => 6],
            ['numero' => 'Mesa 04', 'zona' => 'Salón Principal', 'capacidad' => 2],
            ['numero' => 'Terraza 01', 'zona' => 'Terraza', 'capacidad' => 4],
            ['numero' => 'Terraza 02', 'zona' => 'Terraza', 'capacidad' => 6],
            ['numero' => 'VIP 01', 'zona' => 'Salón VIP', 'capacidad' => 8],
            ['numero' => 'VIP 02', 'zona' => 'Salón VIP', 'capacidad' => 10],
        ];

        foreach ($mesas as $mesa) {
            Mesa::firstOrCreate(['numero' => $mesa['numero']], $mesa);
        }
    }
}
