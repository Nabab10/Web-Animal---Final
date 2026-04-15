<?php

namespace Database\Seeders;

use App\Models\Bovin;
use App\Models\Ferme;
use App\Models\Race;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BovinSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('fermes') || !Schema::hasTable('bovins') || !Schema::hasTable('races')) {
            $this->command->info('Tables fermes/bovins/races non trouvées.');
            return;
        }
        $fermes = Ferme::all();
        $races = Race::all(); 
    
        if ($fermes->isEmpty() || $races->isEmpty()) {
            $this->command->info('Aucune ferme ou race trouvée.');
            return;
        }
        $sexes = ['M', 'F'];
        $total = 0;
        foreach ($fermes as $ferme) {
            $nb = random_int(20, 50);
            $total += $nb;
        
            $bovinsCrees = collect();
        
            for ($i = 0; $i < $nb; $i++) {
                $dateNaissance = now()->subDays(random_int(30, 365 * 7));
                $age = max(1, (int) $dateNaissance->diffInDays(now()));
    
                do {
                    $numeroIdentification = 'BN' . str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
                } while (Bovin::where('numero_identification', $numeroIdentification)->exists());
        
                $bovin = Bovin::create([
                    'ferme_id' => $ferme->id,
                    'parent_id' => null,
                    'nom' => 'Bovin-' . Str::upper(Str::random(5)),
                    'sexe' => $sexes[array_rand($sexes)],
                    'race_id' => $races->random()->id,
                    'numero_identification' => $numeroIdentification,
                    'date_naissance' => $dateNaissance->toDateString(),
                ]);
                $bovinsCrees->push($bovin);
            }
        }
        $this->command->info("Création de {$total} bovins avec parents terminée.");
    }
}
