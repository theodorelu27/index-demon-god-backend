<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/cards.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('cards')->insert([
                'id' => $row[0],
                'card_code' => $row[1],
                'name_oracle' => $row[2],
                'name_en' => $row[3],
                'name_jp' => $row[4] ?? null,
                'name_jp_reading' => $row[5] ?? null,
                'type' => $row[6] ?? null,
                'is_revival' => $row[7] ? 1 : 0,
                'is_contract' => $row[8] ? 1 : 0,
                'cost' => $row[9] ?? null,
                'reduction' => $row[10] ?? null,
                'effect_raw' => $row[11] ?? null,
                'effect_raw_jp' => $row[12] ?? null,
                'symbols' => $row[13] ?? null,
                'extra' => $row[14] ?? null,
                'need_review' => $row[15] ? 1 : 0,
            ]);
        }
    }
}
