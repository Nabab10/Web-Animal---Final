<?php

namespace Database\Seeders;

use App\Models\Race;
use Illuminate\Database\Seeder;

class RaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Race::insert([
            ['nom' => 'Somba'],
            ['nom' => 'Lagunaire'],
            ['nom' => 'Borgou'],
            ['nom' => 'Pabli'],
            ['nom' => 'Goudali'],
            ['nom' => 'White Fulani'],
            ['nom' => 'Azawak'],
        ]);
    }
}
