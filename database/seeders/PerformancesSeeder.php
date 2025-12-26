<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PerformancesSeeder extends Seeder
{
    public function run(): void
    {
        $boeufs = DB::table('boeufs')->pluck('id'); // tous les animaux

        foreach ($boeufs as $boeuf_id) {
            // Naissance
            DB::table('performances')->insert([
                'boeuf_id' => $boeuf_id,
                'categorie_age' => 'naissance',
                'valeur_poids' => rand(25, 45), // poids à la naissance
                'score' => rand(1, 5),
                'date_jour' => Carbon::now(),
            ]);

            // Sevrage
            for ($i = 0; $i < 2; $i++) { // deux mesures par catégorie d’âge
                DB::table('performances')->insert([
                    'boeuf_id' => $boeuf_id,
                    'categorie_age' => 'sevrage',
                    'valeur_poids' => rand(80, 120),
                    'score' => rand(1, 5),
                    'date_jour' => Carbon::now()->addDays($i),
                ]);
            }

            // 1 an
            for ($i = 0; $i < 2; $i++) {
                DB::table('performances')->insert([
                    'boeuf_id' => $boeuf_id,
                    'categorie_age' => '1an',
                    'valeur_poids' => rand(200, 300),
                    'score' => rand(2, 5),
                    'date_jour' => Carbon::now()->addDays(30 + $i),
                ]);
            }

            // Adulte
            for ($i = 0; $i < 2; $i++) {
                DB::table('performances')->insert([
                    'boeuf_id' => $boeuf_id,
                    'categorie_age' => 'adulte',
                    'valeur_poids' => rand(350, 600),
                    'score' => rand(3, 5),
                    'quantite_lait' => rand(0, 20), // litres par jour
                    'qualite_lait' => 'bon',
                    'type_reproduction' => rand(0,1) ? 'saillie' : 'IA',
                    'etat_gestation' => rand(0,1) ? 'enceinte' : 'non enceinte',
                    'date_velage' => rand(0,1) ? Carbon::now()->subMonths(rand(1, 12)) : null,
                    'type_velage' => rand(0,1) ? 'simple' : 'gémellaire',
                    'nombre_petits' => rand(1,2),
                    'date_jour' => Carbon::now()->addDays(60 + $i),
                ]);
            }
        }
    }
}
