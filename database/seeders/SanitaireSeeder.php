<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sanitaire;
use App\Models\Boeuf;

class SanitaireSeeder extends Seeder
{
    public function run(): void
    {
        $boeufs = Boeuf::all();

        if ($boeufs->isEmpty()) {
            $this->command->info('Aucun boeuf trouvé. Créez d\'abord des boeufs.');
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

        foreach ($boeufs as $boeuf) {
            // Chaque boeuf peut avoir 1 à 3 maladies
            $nombre = rand(1, 3);

            for ($i = 0; $i < $nombre; $i++) {
                Sanitaire::create([
                    'maladie' => $maladies[array_rand($maladies)],
                    'boeuf_id' => $boeuf->id,
                ]);
            }
        }

        $this->command->info('Seeder sanitaires exécuté avec succès.');
    }
}
