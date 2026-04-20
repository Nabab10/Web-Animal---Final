<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FermeSeeder extends Seeder
{
    public function run(): void
    {
        
        $fermes = [
            [
                'user_id' => 1,
                'numero_identification' => Str::random(20),
                'nom' => 'Ferme du Soleil',
                'commune' => 'Abomey-Calavi',
                'ville' => 'Cotonou',
                'departement' => 'Littoral',
                'latitude' => 48.8566,
                'longitude' => 2.3522,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'numero_identification' => Str::random(20),
                'nom' => 'Ferme de lui',
                'commune' => 'Abomey-Calavi',
                'ville' => 'Cotonou',
                'departement' => 'Littoral',
                'latitude' => 48.8566,
                'longitude' => 2.3522,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'numero_identification' => Str::random(20),
                'nom' => 'Ferme de lune',
                'commune' => 'Abomey-Calavi',
                'ville' => 'Cotonou',
                'departement' => 'Littoral',
                'latitude' => 48.8566,
                'longitude' => 2.3522,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        DB::table('fermes')->insert($fermes);
    }
}
