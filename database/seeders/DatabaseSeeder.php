<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Fresh Patna City setup: php artisan migrate --seed
     * (The old default "Test User / test@example.com" was removed: it created a login anyone could guess.)
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SliderSeeder::class,
            EventSeeder::class,
            MediaCoverageSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
