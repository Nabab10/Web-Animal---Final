<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EtatCorporelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('etat_corporels')->insert([
            [
                'bovin_id' => 1,
                'score' => 3,
                'date_observation' => Carbon::now()->subDays(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 1,
                'score' => 4,
                'date_observation' => Carbon::now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bovin_id' => 2,
                'score' => 2,
                'date_observation' => Carbon::now()->subDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
