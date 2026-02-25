<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            LanguagesTableSeeder::class,
            LaratrustSeeder::class,
            TenantsTableSeeder::class,
            UsersTableSeeder::class,
            ContractsTableSeeder::class,
        ]);
    }
}
