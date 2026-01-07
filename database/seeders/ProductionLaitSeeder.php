<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductionLaitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('production_laits')->insert([
            [
                'bovin_id' => 1,
                'quantite_lait' => 12.50,
                'date_collecte' => Carbon::now()->subDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'quantite_lait' => 15.20,
                'date_collecte' => Carbon::now()->subDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'quantite_lait' => 10.80,
                'date_collecte' => Carbon::now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
