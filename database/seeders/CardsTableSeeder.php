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
        $header = array_map('trim', array_shift($csv));

        foreach ($csv as $row) {
            $row = array_combine($header, $row) ?: [];

            DB::table('cards')->insert([
                'id' => $row['id'] ?? null,
                'card_code' => $row['card_code'] ?? null,
                'name_oracle' => $row['name_oracle'] ?? null,
                'name_en' => $row['name_en'] ?? null,
                'name_jp' => $row['name_jp'] ?? null,
                'name_jp_reading' => $row['name_jp_reading'] ?? null,
                'type' => $row['type'] ?? null,
                'color' => $row['color'] ?? null,
                'is_revival' => !empty($row['is_revival']) ? 1 : 0,
                'is_contract' => !empty($row['is_contract']) ? 1 : 0,
                'cost' => $row['cost'] ?? null,
                'reduction' => $row['reduction'] ?? null,
                'effect_raw' => $row['effect_raw'] ?? null,
                'effect_raw_jp' => $row['effect_raw_jp'] ?? null,
                'symbols' => $row['symbols'] ?? null,
                'extra' => $row['extra'] ?? null,
                'need_review' => !empty($row['need_review']) ? 1 : 0,
            ]);
        }
    }
}
