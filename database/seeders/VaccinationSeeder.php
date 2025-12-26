<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vaccination;
use App\Models\Boeuf;
use Carbon\Carbon;

class VaccinationSeeder extends Seeder
{
    public function run(): void
    {
        $boeufs = Boeuf::all();

        if ($boeufs->isEmpty()) {
            $this->command->info('Aucun boeuf trouvé. Créez d\'abord des boeufs.');
            return;
        }

        foreach ($boeufs as $boeuf) {
            // 1 à 4 vaccinations par boeuf
            $nombre = rand(1, 4);

            for ($i = 0; $i < $nombre; $i++) {
                Vaccination::create([
                    'date_vaccination' => Carbon::now()->subDays(rand(30, 900)),
                    'boeuf_id' => $boeuf->id,
                ]);
            }
        }

        $this->command->info('Seeder vaccinations exécuté avec succès.');
    }
}
