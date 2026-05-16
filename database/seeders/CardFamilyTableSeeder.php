<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardFamilyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('seeders/data/card_family.csv')));
        array_shift($csv); // remove header

        foreach ($csv as $row) {
            DB::table('card_family')->insert([
                'card_id' => $row[0],
                'family_id' => $row[1],
            ]);
        }
    }
}
