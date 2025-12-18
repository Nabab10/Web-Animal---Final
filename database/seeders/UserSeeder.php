<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Support IT (rôle admin)
        $user1 = User::create([
            'nom' => 'Support',
            'prenom' => 'IT',
            'email' => 'supportit@delcomgroup-tech.com',
            'telephone' => '0700000001',
            'password' => Hash::make('password123'),
        ]);
        $user1->syncRoles(['admin']);

        // Technicien
        $user2 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Tech',
            'email' => 'technicien@delcomgroup-tech.com',
            'telephone' => '0700000002',
            'password' => Hash::make('password123'),
        ]);
        $user2->syncRoles(['technicien']);

        // Fermier
        $user3 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Farmer',
            'email' => 'fermier@delcomgroup-tech.com',
            'telephone' => '0700000003',
            'password' => Hash::make('password123'),
        ]);
        $user3->syncRoles(['fermier']);

        // Chercheur
        $user4 = User::create([
        
            'nom' => 'Doe',
            'prenom' => 'Research',
            'email' => 'chercheur@delcomgroup-tech.com',
            'telephone' => '0700000004',
            'password' => Hash::make('password123'),
        ]);
        $user4->syncRoles(['chercheur']);

        // Fermier 1
        $user5 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer1',
            'email' => 'fermier1@delcomgroup-tech.com',
            'telephone' => '0700000005',
            'password' => Hash::make('password123'),
        ]);
        $user5->syncRoles(['fermier']);

        // Fermier 2
        $user6 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer2',
            'email' => 'fermier2@delcomgroup-tech.com',
            'telephone' => '0700000006',
            'password' => Hash::make('password123'),
        ]);
        $user6->syncRoles(['fermier']);

        // Fermier 3
        $user7 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer3',
            'email' => 'fermier3@delcomgroup-tech.com',
            'telephone' => '0700000007',
            'password' => Hash::make('password123'),
        ]);
        $user7->syncRoles(['fermier']);

        // Fermier 4
        $user8 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer4',
            'email' => 'fermier4@delcomgroup-tech.com',
            'telephone' => '0700000008',
            'password' => Hash::make('password123'),
        ]);
        $user8->syncRoles(['fermier']);

        // Fermier 5
        $user9 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer5',
            'email' => 'fermier5@delcomgroup-tech.com',
            'telephone' => '0700000009',
            'password' => Hash::make('password123'),
        ]);
        $user9->syncRoles(['fermier']);

        // Fermier 6
        $user10 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer6',
            'email' => 'fermier6@delcomgroup-tech.com',
            'telephone' => '0700000010',
            'password' => Hash::make('password123'),
        ]);
        $user10->syncRoles(['fermier']);

        // Fermier 7
        $user11 = User::create([
            'nom' => 'Doe',
            'prenom' => 'Farmer7',
            'email' => 'fermier7@delcomgroup-tech.com',
            'telephone' => '0700000011',
            'password' => Hash::make('password123'),
        ]);
        $user11->syncRoles(['fermier']);

         // Fermier (stagiaires)
         $user12 = User::create([
            'nom' => 'Gille',
            'prenom' => 'ZINZOU',
            'email' => 'stagiaires@delcomgroup-tech.com',
            'telephone' => '0700000011',
            'password' => Hash::make('password123'),
        ]);
        $user12->syncRoles(['fermier']);
        
        $this->command->info('Utilisateurs et rôles créés avec succès.');
    }
}