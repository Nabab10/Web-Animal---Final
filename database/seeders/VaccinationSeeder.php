<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vaccination;
use App\Models\bovin;
use Carbon\Carbon;

class VaccinationSeeder extends Seeder
{
    public function run(): void
    {
        $bovins = bovin::all();

        if ($bovins->isEmpty()) {
            $this->command->info('Aucun bovin trouvé. Créez d\'abord des bovins.');
            return;
        }

        foreach ($bovins as $bovin) {
            // 1 à 4 vaccinations par bovin
            $nombre = rand(1, 4);

            for ($i = 0; $i < $nombre; $i++) {
                Vaccination::create([
                    'date_vaccination' => Carbon::now()->subDays(rand(30, 900)),
                    'bovin_id' => $bovin->id,
                ]);
            }
        }

        $this->command->info('Seeder vaccinations exécuté avec succès.');
    }
}
