<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            ['ar' => ['name' => 'المستأجر الأول'], 'en' => ['name' => 'First Tenant']],
            ['ar' => ['name' => 'المستأجر الثاني'], 'en' => ['name' => 'Second Tenant']],
            ['ar' => ['name' => 'المستأجر الثالث'], 'en' => ['name' => 'Third Tenant']],
        ];

        foreach ($tenants as $tenant) {

            Tenant::create($tenant);

        }//end of for each

    }//end of run

}//end of seeder
