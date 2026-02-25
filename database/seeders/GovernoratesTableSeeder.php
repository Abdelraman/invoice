<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernoratesTableSeeder extends Seeder
{

    public function run(): void
    {
        $governorates = [
            ['country_id' => 1, 'ar' => ['name' => 'مكه'], 'en' => ['name' => 'maka']],
            ['country_id' => 1, 'ar' => ['name' => 'المدينة'], 'en' => ['name' => 'al madina']],
        ];

        foreach ($governorates as $governorate) {

            Governorate::create($governorate);

        }//end of for each

    }//end of run

}//end of seeder
