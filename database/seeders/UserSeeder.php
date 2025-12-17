<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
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
    }
}