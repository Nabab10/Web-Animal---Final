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
            'password' => 'password123',
            'role' => 'fermier',
        ],
        [
            'nom' => 'DOSSA',
            'prenom' => 'Hyppolyte',
            'telephone' => '0167173511',
            'email' => 'dolhip@yahoo.com',
            'password' => 'password123',
            'role' => 'fermier',
        ],
        [
            'nom' => 'DOSSOU',
            'prenom' => 'Michel',
            'telephone' => '0197542744',
            'email' => 'dossoumichel@gmail.com',
            'password' => 'password123',
            'role' => 'fermier',
        ],
        [
            'nom' => 'Mensah',
            'prenom' => 'Adele',
            'telephone' => '0100000008',
            'email' => 'adele.tech1@example.com',
            'password' => 'password123',
            'role' => 'technicien',
        ],
        [
            'nom' => 'Loko',
            'prenom' => 'Brice',
            'telephone' => '0100000009',
            'email' => 'brice.tech2@example.com',
            'password' => 'password123',
            'role' => 'technicien',
        ],
        [
            'nom' => 'Support',
            'prenom' => 'IT',
            'telephone' => '0100000001',
            'email' => 'supportit@delcomgroup-tech.com',
            'password' => 'password123',
            'role' => 'admin',
        ],
        [
            'nom' => 'Gille',
            'prenom' => 'ZINZOU',
            'telephone' => '0700000011',
            'email' => 'stagiaires@delcomgroup-tech.com',
            'password' => 'password123',
            'role' => 'admin',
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

    $this->command->info('Utilisateurs créés avec succès.');
}
}
