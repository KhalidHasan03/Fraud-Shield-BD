<?php

namespace Database\Seeders;

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Content\Database\Seeders\ContentSeeder;
use App\Modules\Location\Database\Seeders\LocationSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AccessSeeder::class,
            ContentSeeder::class,
            LocationSeeder::class,
        ]);
    }
}
