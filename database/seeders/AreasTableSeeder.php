<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreasTableSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['governorate_id' => 1, 'ar' => ['name' => 'أجياد'], 'en' => ['name' => 'agiad']],
            ['governorate_id' => 1, 'ar' => ['name' => 'العزيزية'], 'en' => ['name' => 'azizia']],

            ['governorate_id' => 2, 'ar' => ['name' => 'قباء'], 'en' => ['name' => 'quba']],
            ['governorate_id' => 2, 'ar' => ['name' => 'البحر'], 'en' => ['name' => 'bahr']],

        ];

        foreach ($areas as $area) {

            Area::create($area);

        }//end of for each

    }//end of run

}//end of seeder
