<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesa;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [];
        for ($i = 1; $i <= 12; $i++) {
            $mesas[] = ['numero' => (string)$i, 'zona' => $i <= 8 ? 'Salón' : 'Terraza', 'capacidad' => 4, 'estado' => 'libre'];
        }

        foreach ($mesas as $m) {
            Mesa::create($m);
        }
    }
}
