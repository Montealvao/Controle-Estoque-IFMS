<?php

namespace Database\Seeders;

use App\Enums\EPapel;
use App\Models\Papel;
use Illuminate\Database\Seeder;

class PapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (EPapel::cases() as $papel) {
            Papel::firstOrCreate(['nome' => $papel->value]);
        }
    }
}
