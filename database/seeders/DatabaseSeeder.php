<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CardsTableSeeder::class);
        $this->resetAutoIncrement('cards');

        $this->call(FamiliesTableSeeder::class);
        $this->resetAutoIncrement('families');

        $this->call(SetsTableSeeder::class);
        $this->resetAutoIncrement('sets');

        $this->call([
            CardFamilyTableSeeder::class,
            CardLegalitiesTableSeeder::class,
            CardLevelsTableSeeder::class,
            CardSetTableSeeder::class,
        ]);
    }

    private function resetAutoIncrement(string $table): void
    {
        $maxId = DB::table($table)->max('id');
        DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = " . ($maxId + 1));
    }
}
