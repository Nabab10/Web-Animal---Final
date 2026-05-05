<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nom' => 'Support',
                'prenom' => 'IT',
                'telephone' => '0100000001',
                'email' => 'supportit@delcomgroup-tech.com',
                'password' => 'IT@Support#2024!',
                'role' => 'admin',
            ],
            [
                'nom' => 'Gille',
                'prenom' => 'ZINZOU',
                'telephone' => '0157918646',
                'email' => 'gilleszinsou529@gmail.com',
                'password' => 'gilles@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'HOUETO',
                'prenom' => 'Fidèle',
                'telephone' => '0152819559',
                'email' => 'fidelehoueto27@gmail.com',
                'password' => 'fidele@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'TABE',
                'prenom' => 'Zackari',
                'telephone' => '0153958777',
                'email' => 'tabezikililou@gmail.com',
                'password' => 'tabe@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'AIZO',
                'prenom' => 'Scholastique',
                'telephone' => '0167601605',
                'email' => '
aizoscholastique@gmail.com',
                'password' => 'scholastique@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'ABALLO',
                'prenom' => 'Robinson',
                'telephone' => '0157918646',
                'email' => 'robinsonaballo10@gmail.com',
                'password' => 'Robinson@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'ZINZALO',
                'prenom' => 'Jérémie',
                'telephone' => '0157918646',
                'email' => 'jzinsalo3@gmail.com',
                'password' => 'jeremie@Bovin2024!',
                'role' => 'fermier',
            ],

            [
                'nom' => 'AGUESSY',
                'prenom' => 'Fréjus',
                'telephone' => '0190775682',
                'email' => 'nortonfrejus77@gmail.com',
                'password' => 'Bovin@Ferme2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOHOUIN',
                'prenom' => 'Thierry',
                'telephone' => '0197895657',
                'email' => 'dohouint@gmail.com',
                'password' => 'elevageSecure#2024',
                'role' => 'fermier',
            ],
            [
                'nom' => 'GBEDANDE',
                'prenom' => 'Dario',
                'telephone' => '0196694389',
                'email' => 'dariogbedande@gmail.com',
                'password' => 'dario@Bovin2024!',
                'role' => 'fermier',
            ],

            [
                'nom' => 'DOSSA',
                'prenom' => 'Hyppolyte',
                'telephone' => '0167173511',
                'email' => 'dolhip@yahoo.com',
                'password' => 'dossa#2024Safe',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOSSOU',
                'prenom' => 'Michel',
                'telephone' => '0197542744',
                'email' => 'dossoumichel@gmail.com',
                'password' => 'dossoumichel@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'HOUNKPATIN',
                'prenom' => 'Gildas',
                'telephone' => '0162526841',
                'email' => 'gildashounkpatin0@gmail.com',
                'password' => 'gildas@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'AKO',
                'prenom' => 'Nissa',
                'telephone' => '0191134880',
                'email' => 'nissabola@gmail.com',
                'password' => 'nissa@Bovin2024!',
                'role' => 'fermier',
            ],
            [
                
                'nom' => 'SEYI',
                'prenom' => 'VANVANHOSSOU',
                'telephone' => '0100000001',
                'email' => 'seyi.vanvanhossou@uni-giessen.de',
                'password' => 'Bovin@2024!Secure',
                'role' => 'fermier',
            ]
        ];
        foreach ($users as $userData) {
            $user = User::create([
                'nom' => $userData['nom'],
                'prenom' => $userData['prenom'],
                'telephone' => $userData['telephone'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
