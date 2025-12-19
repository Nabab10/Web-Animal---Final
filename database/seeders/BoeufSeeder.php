<?php

namespace Database\Seeders;

use App\Models\Boeuf;
use App\Models\Ferme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BoeufSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('fermes') || !Schema::hasTable('boeufs')) {
            $this->command->info('Tables fermes/boeufs non trouvées. Lancez d\'abord les migrations (ex: php artisan migrate).');
            return;
        }

        $fermes = Ferme::query()->get();

        if ($fermes->isEmpty()) {
            $this->command->info('Aucune ferme trouvée. Exécutez d\'abord FermeSeeder.');
            return;
        }

        $total = 0;
        $sexes = ['M', 'F'];

        foreach ($fermes as $ferme) {
            $nb = random_int(20, 50);
            $total += $nb;

            for ($i = 0; $i < $nb; $i++) {
                $naissance = now()->subDays(random_int(30, 365 * 7)); 
                $debutVie = $naissance->copy();
                $finVie = $naissance->copy()->addDays(random_int(365, 365 * 10)); 

                do {
                    $numeroIdentification = 'BN' . str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
                } while (Boeuf::where('numero_identification', $numeroIdentification)->exists());

                Boeuf::create([
                    'ferme_id' => $ferme->id,
                    'nom' => 'Boeuf-' . Str::upper(Str::random(6)),
                    'sexe' => $sexes[array_rand($sexes)],
                    'numero_identification' => $numeroIdentification,
                    'date_naissance' => $naissance->toDateString(),
                    'date_debut_vie' => $debutVie->toDateString(),
                    'date_fin_vie' => $finVie->toDateString(),
                ]);
            }
        }

        $this->command->info(sprintf('Création de %d boeufs terminée (entre 20 et 50 par ferme).', $total));
    }
}


