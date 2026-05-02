<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VelageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('velages')->insert([
            [
                'bovin_id' => 1,
                'date_velage' => Carbon::now()->subMonths(1),
                'type_velage' => 'Normal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'date_velage' => Carbon::now()->subMonths(2),
                'type_velage' => 'Difficile',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 3,
                'date_velage' => Carbon::now()->subMonths(3),
                'type_velage' => 'Césarienne',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'date_velage' => Carbon::now()->subYears(2),
                'type_velage' => 'Normal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'date_velage' => Carbon::now()->subMonths(8),
                'type_velage' => 'Difficile',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
