<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardSetTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/card_set.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('card_set')->insert([
                'card_id' => $row[0],
                'set_id' => $row[1],
                'rarity' => $row[2] ?? null,
                'artist' => $row[3] ?? null,
                'flavor' => $row[4] ?? null,
                'flavor_jp' => $row[5] ?? null,
                'is_primary' => $row[6] ? 1 : 0,
                'image_path' => $row[7] ?? null,
            ]);
        }
    }
}
