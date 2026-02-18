<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GestationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gestations')->insert([
            [
                'bovin_id' => 1,
                'etat_gestation' => 'Gestante',
                'date_diagnostic' => Carbon::now()->subMonths(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'etat_gestation' => 'Non gestante',
                'date_diagnostic' => Carbon::now()->subMonths(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 3,
                'etat_gestation' => 'Gestante',
                'date_diagnostic' => Carbon::now()->subMonths(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
