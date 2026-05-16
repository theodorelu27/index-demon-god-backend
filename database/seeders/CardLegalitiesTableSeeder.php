<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardLegalitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/card_legalities.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('card_legalities')->insert([
                'card_id' => $row[0],
                'eternal' => $row[1] ?? null,
                'standard' => $row[2] ?? null,
                'diva' => $row[3] ?? null,
                'diva_producer_cup' => $row[4] ?? null,
                'collaboration' => $row[5] ?? null,
            ]);
        }
    }
}
