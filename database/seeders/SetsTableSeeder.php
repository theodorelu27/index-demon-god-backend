<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SetsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/sets.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('sets')->insert([
                'id' => $row[0],
                'set_code' => $row[1],
                'set_name' => $row[2],
                'set_name_jp' => $row[3] ?? null,
                'block' => $row[4] ?? null,
            ]);
        }
    }
}
