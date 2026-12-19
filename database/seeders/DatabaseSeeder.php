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
   public function run(): void
{
    $manufacturers = \App\Models\Manufacturer::factory()->count(5)->create();

    \App\Models\Medicine::factory()
        ->count(26)
        ->recycle($manufacturers)
        ->create();
}
}
