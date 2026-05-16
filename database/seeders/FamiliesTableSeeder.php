<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FamiliesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/families.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('families')->insert([
                'id' => $row[0],
                'name' => $row[1],
                'name_jp' => $row[2] ?? null,
                'name_jp_reading' => $row[3] ?? null,
            ]);
        }
    }
}
