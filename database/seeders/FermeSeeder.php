<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ferme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FermeSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer tous les utilisateurs avec le rôle fermier
        $fermiers = User::role('fermier')->get();

        if ($fermiers->isEmpty()) {
            $this->command->info('Aucun utilisateur avec le rôle fermier trouvé. Créez d\'abord des utilisateurs avec le rôle fermier.');
            return;
        }

        $fermes = [
            [
                'nom' => 'Ferme de la Vallée Heureuse',
                'latitude' => 6.3667,
                'longitude' => 2.4333,
            ],
            [
                'nom' => 'Ferme du Soleil Levant',
                'latitude' => 6.4969,
                'longitude' => 2.6289,
            ],
            [
                'nom' => 'Ferme des Trois Collines',
                'latitude' => 6.4833,
                'longitude' => 2.6167,
            ],
            [
                'nom' => 'Ferme du Bon Berger',
                'latitude' => 6.4667,
                'longitude' => 2.6000,
            ],
        ];

        foreach ($fermiers as $index => $fermier) {
            $fermeData = $fermes[$index % count($fermes)];
            
            Ferme::create([
                'nom' => $fermeData['nom'] . ' - ' . $fermier->prenom,
                'latitude' => $fermeData['latitude'] + (mt_rand(-50, 50) / 1000),
                'longitude' => $fermeData['longitude'] + (mt_rand(-50, 50) / 1000), 
                'user_id' => $fermier->id,
            ]);
        }

        $this->command->info(sprintf('Création de %d fermes terminée.', $fermiers->count()));
    }
}