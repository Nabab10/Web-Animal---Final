<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PoidsAnimalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('poids_animals')->insert([
            [
                'bovin_id' => 1,
                'categorie_age' => 'Veau',
                'valeur_poids' => 120.50,
                'date_mesure' => Carbon::now()->subDays(30),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'categorie_age' => 'Jeune',
                'valeur_poids' => 250.75,
                'date_mesure' => Carbon::now()->subDays(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'categorie_age' => 'Adulte',
                'valeur_poids' => 480.20,
                'date_mesure' => Carbon::now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
