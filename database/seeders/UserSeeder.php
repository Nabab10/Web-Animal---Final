<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        // Support IT (rôle admin)
        $user1 = User::create([
        
            'nom' => 'Support',
            'prenom' => 'IT',
            'email' => 'supportit@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user1->syncRoles(['admin']);

        // Technicien
        $user2 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Tech',
            'email' => 'technicien@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user2->syncRoles(['technicien']);

        // Fermier
        $user3 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Farmer',
            'email' => 'fermier@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user3->syncRoles(['fermier']);

        // Chercheur
        $user4 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Research',
            'email' => 'chercheur@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user4->syncRoles(['chercheur']);

        // Fermier 1
        $user5 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Farmer1',
            'email' => 'fermier1@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user5->syncRoles(['fermier']);

        // Fermier 2
        $user6 = User::create([
         
            'nom' => 'Doe',
            'prenom' => 'Farmer2',
            'email' => 'fermier2@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user6->syncRoles(['fermier']);

            // Fermier 2
        $user7 = User::create([
         
            'nom' => 'Zinsou',
            'prenom' => 'Gilles',
            'email' => 'stagiaire@delcomgroup-tech.com',
            'password' => Hash::make('password123'),
        ]);
        $user6->syncRoles(['fermier']);

        $this->command->info('Utilisateurs et rôles créés avec succès.');
=======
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
            // 6 fermiers
            [
                'nom' => 'Akpo',
                'prenom' => 'Jean',
                'telephone' => '0100000002',
                'email' => 'jean.fermier1@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Adjovi',
                'prenom' => 'Marie',
                'telephone' => '0100000003',
                'email' => 'marie.fermier2@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Toko',
                'prenom' => 'Paul',
                'telephone' => '0100000004',
                'email' => 'paul.fermier3@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Gnonlonfoun',
                'prenom' => 'Sophie',
                'telephone' => '0100000005',
                'email' => 'sophie.fermier4@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Zinsou',
                'prenom' => 'Pierre',
                'telephone' => '0100000006',
                'email' => 'pierre.fermier5@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Kouassi',
                'prenom' => 'Jean',
                'telephone' => '0100000007',
                'email' => 'jean.fermier6@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            // 2 techniciens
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
                'nom' => 'Gille',
                'prenom' => 'ZINZOU',
                'telephone' => '0700000011',
                'email' => 'stagiaires@delcomgroup-tech.com',
                'password' => 'password123',
                'role' => 'admin',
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
                'nom' => 'AGUESSY',
                'prenom' => 'Fréjus',
                'telephone' => '0100000001',
                'email' => 'nortonfrejus77@gmail.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'DOHOUIN',
                'prenom' => 'Thierry',
                'telephone' => '0197895657',
                'email' => 'dohouint@gmail.com',
                'password' => 'password123',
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
>>>>>>> f19d81be528381d274f2fd624459d145707d81cd
    }
}
