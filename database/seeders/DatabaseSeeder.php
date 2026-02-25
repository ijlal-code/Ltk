<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run()
{
    $this->call([
        ISO9001Seeder::class,
        ISO14001Seeder::class,
        ISO45001Seeder::class,
        ISO50001Seeder::class,
        ISO37001Seeder::class,
    ]);
}
}
