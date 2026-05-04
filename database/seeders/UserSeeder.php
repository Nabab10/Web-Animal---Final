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
                'nom' => 'SEYI',
                'prenom' => 'VANVANHOSSOU',
                'telephone' => '0100000001',
                'email' => 'seyi.vanvanhossou@uni-giessen.de',
                'password' => 'Bovin@2024!Secure',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOSSA',
                'prenom' => 'Hyppolyte',
                'telephone' => '0167173511',
                'email' => 'dolhip@yahoo.com',
                'password' => 'Elevage#2024Safe',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOSSOU',
                'prenom' => 'Michel',
                'telephone' => '0197542744',
                'email' => 'dossoumichel@gmail.com',
                'password' => 'Ferme@Bovin2024!',
                'role' => 'fermier',
            ],
          
            [
                'nom' => 'Akpo',
                'prenom' => 'Jean',
                'telephone' => '0100000002',
                'email' => 'jean.fermier1@example.com',
                'password' => 'Betail#Secure2024',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Adjovi',
                'prenom' => 'Marie',
                'telephone' => '0100000003',
                'email' => 'marie.fermier2@example.com',
                'password' => 'Elevage@Bovin#2024',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Toko',
                'prenom' => 'Paul',
                'telephone' => '0100000004',
                'email' => 'paul.fermier3@example.com',
                'password' => 'BovinTech@2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Gnonlonfoun',
                'prenom' => 'Sophie',
                'telephone' => '0100000005',
                'email' => 'sophie.fermier4@example.com',
                'password' => 'FermeSecure#2024',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Zinsou',
                'prenom' => 'Pierre',
                'telephone' => '0100000006',
                'email' => 'pierre.fermier5@example.com',
                'password' => 'Bovin@Elevage2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Kouassi',
                'prenom' => 'Jean',
                'telephone' => '0100000007',
                'email' => 'jean.fermier6@example.com',
                'password' => 'TechBovin#2024',
                'role' => 'fermier',
            ],
            // 2 techniciens
            [
                'nom' => 'Mensah',
                'prenom' => 'Adele',
                'telephone' => '0100000008',
                'email' => 'adele.tech1@example.com',
                'password' => 'Tech@Bovin2024!',
                'role' => 'technicien',
            ],
            [
                'nom' => 'Loko',
                'prenom' => 'Brice',
                'telephone' => '0100000009',
                'email' => 'brice.tech2@example.com',
                'password' => 'BovinTech#Secure2024',
                'role' => 'technicien',
            ],
            [
                'nom' => 'Gille',
                'prenom' => 'ZINZOU',
                'telephone' => '0700000011',
                'email' => 'stagiaires@delcomgroup-tech.com',
                'password' => 'Admin@Bovin2024!',
                'role' => 'admin',
            ],
            [
                'nom' => 'Support',
                'prenom' => 'IT',
                'telephone' => '0100000001',
                'email' => 'supportit@delcomgroup-tech.com',
                'password' => 'IT@Support#2024!',
                'role' => 'admin',
            ],
            [
                'nom' => 'AGUESSY',
                'prenom' => 'Fréjus',
                'telephone' => '0100000001',
                'email' => 'nortonfrejus77@gmail.com',
                'password' => 'Bovin@Ferme2024!',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOHOUIN',
                'prenom' => 'Thierry',
                'telephone' => '0197895657',
                'email' => 'dohouint@gmail.com',
                'password' => 'ElevageSecure#2024',
                'role' => 'fermier',
            ],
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
