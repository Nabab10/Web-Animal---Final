<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Créer les permissions de l'application et les assigner aux rôles
     */
    public function run(): void
    {
      
        $permissions = [
            // === FERMES ===
            'fermes.view',           // Voir toutes les fermes
            'fermes.view-own',       // Voir uniquement ses propres fermes (pour fermier)
            'fermes.create',         // Créer une ferme
            'fermes.update',         // Modifier une ferme
            'fermes.update-own',     // Modifier uniquement ses propres fermes
            'fermes.delete',         // Supprimer une ferme
            'fermes.export',         // Exporter les fermes

            // === BOVINS ===
            'bovins.view',           // Voir tous les bovins
            'bovins.view-own',       // Voir uniquement les bovins de ses fermes
            'bovins.create',         // Créer un bovin
            'bovins.update',         // Modifier un bovin
            'bovins.update-own',     // Modifier uniquement les bovins de ses fermes
            'bovins.delete',         // Supprimer un bovin
            'bovins.export',         // Exporter les bovins

            // === UTILISATEURS ===
            'users.view',            // Voir tous les utilisateurs
            'users.create',          // Créer un utilisateur
            'users.update',          // Modifier un utilisateur
            'users.delete',          // Supprimer un utilisateur
            'users.export',          // Exporter les utilisateurs

            // === RÔLES ET PERMISSIONS ===
            'roles.view',            // Voir les rôles
            'roles.manage',          // Gérer les rôles et permissions (créer, modifier, assigner)

            // === LOGS ===
            'logs.view',             // Voir les logs de l'application

            // === ADMINISTRATION ===
            'admin.access',          // Accéder au menu Administration
            'admin.settings',        // Gérer les paramètres système

            // === STATISTIQUES ===
            'statistics.view',       // Voir les statistiques globales
            'statistics.view-own',   // Voir les statistiques de ses fermes uniquement
        ];

        // Créer les permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        $this->command->info('Permissions créées avec succès.');

        // Assigner les permissions aux rôles
        $this->assignPermissionsToRoles();

        $this->command->info('Permissions assignées aux rôles avec succès.');
    }

    /**
     * Assigner les permissions aux rôles selon leurs responsabilités
     */
    private function assignPermissionsToRoles(): void
    {
        // === ADMINISTRATEUR : Toutes les permissions ===
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->givePermissionTo(Permission::all());
            $this->command->info('✓ Admin : Toutes les permissions');
        }

        // === TECHNICIEN : Accès complet aux fermes et bovins, pas d'administration ===
        $technicien = Role::where('name', 'technicien')->first();
        if ($technicien) {
            $technicien->givePermissionTo([
                'fermes.view',
                'fermes.create',
                'fermes.update',
                'fermes.export',
                'bovins.view',
                'bovins.create',
                'bovins.update',
                'bovins.export',
                'statistics.view',
            ]);
            $this->command->info('✓ Technicien : Accès complet fermes/bovins, statistiques');
        }

        // === FERMIER : Uniquement ses propres fermes et bovins ===
        $fermier = Role::where('name', 'fermier')->first();
        if ($fermier) {
            $fermier->givePermissionTo([
                'fermes.view-own',
                'fermes.create',
                'fermes.update-own',
                'bovins.view-own',
                'bovins.create',
                'bovins.update-own',
                'statistics.view-own',
            ]);
            $this->command->info('✓ Fermier : Accès limité à ses propres fermes/bovins');
        }

        // === CHERCHEUR : Lecture seule sur toutes les données, statistiques ===
        $chercheur = Role::where('name', 'chercheur')->first();
        if ($chercheur) {
            $chercheur->givePermissionTo([
                'fermes.view',
                'bovins.view',
                'statistics.view',
                'bovins.export',
                'fermes.export',
            ]);
            $this->command->info('✓ Chercheur : Lecture seule, export, statistiques');
        }
    }
}

