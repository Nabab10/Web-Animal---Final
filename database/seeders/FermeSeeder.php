<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ferme;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class FermeSeeder extends Seeder
{
    public function run(): void
    {
        $fermiers = User::query()
            ->whereHas('roles', static function ($query) {
                $query->where('name', 'fermier');
            })
            ->get();

        if ($fermiers->isEmpty()) {
            $this->command->info('Aucun utilisateur avec le rôle fermier trouvé. Créez d\'abord des utilisateurs avec le rôle fermier.');
            return;
        }

        $fermes = [
            [
                'nom' => 'Ferme de la Vallée Heureuse',
                'ville' => 'Cotonou',
                'commune' => 'Littoral',
                'departement' => 'Littoral',
                'latitude' => 6.3667,
                'longitude' => 2.4333,
            ],
           
            [
                'nom' => 'Ferme du Soleil Levant',
                'ville' => 'Abomey-Calavi',
                'commune' => 'Abomey-Calavi',
                'departement' => 'Atlantique',
                'latitude' => 6.4969,
                'longitude' => 2.6289,
            ],
            [
                'nom' => 'Ferme des Trois Collines',
                'ville' => 'Porto-Novo',
                'commune' => 'Porto-Novo',
                'departement' => 'Ouémé',
                'latitude' => 6.4833,
                'longitude' => 2.6167,
            ],
            [
                'nom' => 'Ferme du Bon Berger',
                'ville' => 'Ouidah',
                'commune' => 'Ouidah',
                'departement' => 'Atlantique',
                'latitude' => 6.4667,
                'longitude' => 2.6000,
            ],
        ];

        $nombreFermes = 20;
        for ($i = 0; $i < $nombreFermes; $i++) {
            $fermier = $fermiers[$i % $fermiers->count()];
            $fermeData = $fermes[$i % count($fermes)];
            do {
                $numeroIdentification = 'FM' . Str::upper(Str::random(8));
            } while (Ferme::where('numero_identification', $numeroIdentification)->exists());
            
            Ferme::create([
                'nom' => $fermeData['nom'] . ' - ' . $fermier->prenom . ' #' . ($i + 1),
                'numero_identification' => $numeroIdentification,
                'ville' => $fermeData['ville'],
                'commune' => $fermeData['commune'],
                'departement' => $fermeData['departement'],
                'latitude' => $fermeData['latitude'] + (mt_rand(-50, 50) / 1000),
                'longitude' => $fermeData['longitude'] + (mt_rand(-50, 50) / 1000), 
                'user_id' => $fermier->id,
            ]);
        }

        $this->command->info(sprintf('Création de %d fermes terminée.', $nombreFermes));
    }
}