<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SiteSettingSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            BlogSeeder::class,
        ]);
    }
}
