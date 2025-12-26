<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Traitement;
use App\Models\Boeuf;
use Carbon\Carbon;

class TraitementSeeder extends Seeder
{
    public function run(): void
    {
        $boeufs = Boeuf::all();

        if ($boeufs->isEmpty()) {
            $this->command->info('Aucun boeuf trouvé. Créez d\'abord des boeufs.');
            return;
        }

        foreach ($boeufs as $boeuf) {
            // 0 à 3 traitements par boeuf
            $nombre = rand(0, 3);

            for ($i = 0; $i < $nombre; $i++) {
                Traitement::create([
                    'date_traitement' => Carbon::now()->subDays(rand(15, 600)),
                    'boeuf_id' => $boeuf->id,
                ]);
            }
        }

        $this->command->info('Seeder traitements exécuté avec succès.');
    }
}
