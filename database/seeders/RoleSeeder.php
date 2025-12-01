<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Créer les rôles de l'application
     */
    public function run(): void
    {
        $roles = [
            'technicien',
            'fermier',
            'admin',
            'chercheur'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role],
                ['guard_name' => 'web']
            );
        }

        $this->command->info('Rôles créés avec succès : technicien, fermier, admin, chercheur');
    }
}

