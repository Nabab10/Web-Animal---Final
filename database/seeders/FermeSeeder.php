<?php

namespace Database\Seeders;

// use App\Models\Ferme;
// use App\Models\User;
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
            ]
        ];
        DB::table('fermes')->insert($fermes);
    }
}
