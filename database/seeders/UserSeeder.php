<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->call(RoleSeeder::class);

        // Support IT (rôle admin)
        $user1 = User::updateOrCreate(['email' => 'supportit@delcomgroup-tech.com'], [
            'nom' => 'Support',
            'prenom' => 'IT',
            'telephone' => '0700000001',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user1->syncRoles(['admin']);

        // Technicien
        $user2 = User::updateOrCreate(['email' => 'technicien@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Tech',
            'telephone' => '0700000002',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user2->syncRoles(['technicien']);

        // Fermier
        $user3 = User::updateOrCreate(['email' => 'fermier@delcomgroup-tech.com'], [
        
            'nom' => 'Doe',
            'prenom' => 'Farmer',
            'telephone' => '0700000003',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user3->syncRoles(['fermier']);

        // Chercheur
        $user4 = User::updateOrCreate(['email' => 'chercheur@delcomgroup-tech.com'], [
        
            'nom' => 'Doe',
            'prenom' => 'Research',
            'telephone' => '0700000004',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user4->syncRoles(['chercheur']);

        // Fermier 1
        $user5 = User::updateOrCreate(['email' => 'fermier1@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer1',
            'telephone' => '0700000005',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user5->syncRoles(['fermier']);

        // Fermier 2
        $user6 = User::updateOrCreate(['email' => 'fermier2@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer2',
            'telephone' => '0700000006',
           'password' => Hash::make('Delcom@123'),
        ]);
        $user6->syncRoles(['fermier']);

        // Fermier 3
        $user7 = User::updateOrCreate(['email' => 'fermier3@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer3',
            'telephone' => '0700000007',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user7->syncRoles(['fermier']);

        // Fermier 4
        $user8 = User::updateOrCreate(['email' => 'fermier4@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer4',
            'telephone' => '0700000008',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user8->syncRoles(['fermier']);

        // Fermier 5
        $user9 = User::updateOrCreate(['email' => 'fermier5@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer5',
            'telephone' => '0700000009',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user9->syncRoles(['fermier']);

        // Fermier 6
        $user10 = User::updateOrCreate(['email' => 'fermier6@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer6',
            'telephone' => '0700000010',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user10->syncRoles(['fermier']);

        // Fermier 7
        $user11 = User::updateOrCreate(['email' => 'fermier7@delcomgroup-tech.com'], [
            'nom' => 'Doe',
            'prenom' => 'Farmer7',
            'telephone' => '0700000011',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user11->syncRoles(['fermier']);

         // Fermier (stagiaires)
         $user12 = User::updateOrCreate(['email' => 'stagiaires@delcomgroup-tech.com'], [
            'nom' => 'Gilles',
            'prenom' => 'ZINSOU',
            'telephone' => '0700000021',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user12->syncRoles(['fermier']);

        $user13 = User::updateOrCreate(['email' => 'michel.dossou@delcomgroup-tech.com'], [
            'nom' => 'Michel',
            'prenom' => 'DOSSOU',
            'telephone' => '0700000012',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user13->syncRoles(['admin']);
        $user14 = User::updateOrCreate(['email' => 'gilleszinsou529@gmail.com'], [
            'nom' => 'ZINSOU',
            'prenom' => 'Gilson',
            'telephone' => '0700000001',
            'password' => Hash::make('Delcom@123'),
        ]);
        $user14->syncRoles(['admin']);
        $this->command->info('Utilisateurs et rôles créés avec succès.');
    }
}