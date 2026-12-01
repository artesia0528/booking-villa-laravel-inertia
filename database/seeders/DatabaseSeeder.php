<?php

namespace Database\Seeders;

use App\Support\ContentCache;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            VillaSeeder::class,
            ContentSeeder::class,
        ]);

        ContentCache::bump();
    }
}
