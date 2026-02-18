<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReproductionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reproductions')->insert([
            [
                'bovin_id' => 1,
                'type' => 'Insémination artificielle',
                'date_reproduction' => Carbon::now()->subMonths(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'type' => 'Saillie naturelle',
                'date_reproduction' => Carbon::now()->subMonths(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'type' => 'Insémination artificielle',
                'date_reproduction' => Carbon::now()->subMonths(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
