<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            RaceSeeder::class,
            ProvenanceSeeder::class,
            //  BovinSeeder::class
            // SanitaireSeeder::class,
            // VaccinationSeeder::class,
            // TraitementSeeder::class,
            // PerformancesSeeder::class,
            // EtatCorporelSeeder::class,
            // PoidsAnimalSeeder::class,
            // ProductionLaitSeeder::class,
            // ReproductionSeeder::class,
            //  GestationSeeder::class,
            //  VelageSeeder::class,
            // FermeSeeder::class,
        ]);
    }
}
