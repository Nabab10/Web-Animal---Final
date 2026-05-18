<?php

namespace Database\Seeders;

use App\Models\Provenance;
use Illuminate\Database\Seeder;

class ProvenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Provenance::insert([
            ['nom' => 'Naissance'],
            ['nom' => 'Achat'],
            ['nom' => 'Transfert'],
        ]);
    }
}
