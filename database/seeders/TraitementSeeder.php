<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Traitement;
use App\Models\bovin;
use Carbon\Carbon;

class TraitementSeeder extends Seeder
{
    public function run(): void
    {
        $bovins = bovin::all();

        if ($bovins->isEmpty()) {
            $this->command->info('Aucun bovin trouvé. Créez d\'abord des bovins.');
            return;
        }

        foreach ($bovins as $bovin) {
            // 0 à 3 traitements par bovin
            $nombre = rand(0, 3);

            for ($i = 0; $i < $nombre; $i++) {
                Traitement::create([
                    'date_traitement' => Carbon::now()->subDays(rand(15, 600)),
                    'bovin_id' => $bovin->id,
                ]);
            }
        }

        $this->command->info('Seeder traitements exécuté avec succès.');
    }
}
