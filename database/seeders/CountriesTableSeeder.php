<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'currency_id' => 1, 'ar' => ['name' => 'السعودية'], 'en' => ['name' => 'saudi arabia'],
                'flag' => 'flag-ksa.png', 'code' => '966',
            ],
            [
                'currency_id' => 5, 'ar' => ['name' => 'المغرب'], 'en' => ['name' => 'Morocco'],
                'flag' => 'flag-morocco.png', 'code' => '212',
            ],
        ];

        foreach ($countries as $country) {

            Country::create($country);

        }//end of for each

    }//end of run

}//end of seeder
