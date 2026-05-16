<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardLevelsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/card_levels.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB ::table('card_levels')->insert([
                'card_id' => $row[0],
                'level' => $row[1],
                'bp' => $row[2],
                'condition' => $row[3] ?? null,
                'is_true_release' => $row[4] ? 1 : 0,
                'is_brave_plus' => $row[5] ? 1 : 0,
            ]);
        }
    }
}
