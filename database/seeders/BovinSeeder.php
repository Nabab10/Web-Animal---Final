<?php

namespace Database\Seeders;

use App\Models\Bovin;
use App\Models\Ferme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BovinSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('fermes') || !Schema::hasTable('bovins')) {
            $this->command->info('Tables fermes/bovins non trouvées.');
            return;
        }

        $fermes = Ferme::all();

        if ($fermes->isEmpty()) {
            $this->command->info('Aucune ferme trouvée.');
            return;
        }

        $sexes = ['M', 'F'];
        $races = ['Holstein', 'Montbéliarde', 'Charolaise', 'Zébu', 'Normande'];
        $total = 0;

        foreach ($fermes as $ferme) {

            // -------------------------
            // PHASE 1 : création
            // -------------------------
            $nb = random_int(20, 50);
            $total += $nb;

            $bovinsCrees = collect();

            for ($i = 0; $i < $nb; $i++) {

                $dateNaissance = now()->subDays(random_int(30, 365 * 7));
                $age = (int) $dateNaissance->diffInYears(now());

                do {
                    $numeroIdentification = 'BN' . str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
                } while (Bovin::where('numero_identification', $numeroIdentification)->exists());

                $bovin = Bovin::create([
                    'ferme_id' => $ferme->id,
                    'parent_id' => null, // provisoire
                    'nom' => 'Bovin-' . Str::upper(Str::random(5)),
                    'sexe' => $sexes[array_rand($sexes)],
                    'race' => $races[array_rand($races)],
                    'age' => $age,
                    'numero_identification' => $numeroIdentification,
                    'date_naissance' => $dateNaissance->toDateString(),
                ]);

                $bovinsCrees->push($bovin);
            }

            // -------------------------
            // PHASE 2 : assignation des parents
            // -------------------------
            foreach ($bovinsCrees as $bovin) {

                // 60% de chance d’avoir un parent
                if (rand(1, 100) <= 60) {

                    // Parent plus âgé uniquement
                    $parentsPossibles = $bovinsCrees->filter(
                        fn ($p) => $p->id !== $bovin->id
                            && $p->date_naissance < $bovin->date_naissance
                    );

                    if ($parentsPossibles->isNotEmpty()) {
                        $bovin->update([
                            'parent_id' => $parentsPossibles->random()->id
                        ]);
                    }
                }
            }
        }

        $this->command->info("Création de {$total} bovins avec parents terminée.");
    }
}
