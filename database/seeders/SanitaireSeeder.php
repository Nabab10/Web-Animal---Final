<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sanitaire;
use App\Models\bovin;

class SanitaireSeeder extends Seeder
{
    public function run(): void
    {
        $bovins = bovin::all();

        if ($bovins->isEmpty()) {
            $this->command->info('Aucun bovin trouvé. Créez d\'abord des bovins.');
            return;
        }

        $maladies = [
            'Brucellose',
            'Tuberculose bovine',
            'Fièvre aphteuse',
            'Charbon bactéridien',
            'Dermatose nodulaire',
            'Parasitoses internes',
        ];

        foreach ($bovins as $bovin) {
            // Chaque bovin peut avoir 1 à 3 maladies
            $nombre = rand(1, 3);

            for ($i = 0; $i < $nombre; $i++) {
                Sanitaire::create([
                    'maladie' => $maladies[array_rand($maladies)],
                    'bovin_id' => $bovin->id,
                ]);
            }
        }

        $this->command->info('Seeder sanitaires exécuté avec succès.');
    }
}
