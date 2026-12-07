<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(HomeContentSeeder::class);
        $this->call(PlantTagSeeder::class);
        $this->call(PearTeaSeeder::class);
    }
}
