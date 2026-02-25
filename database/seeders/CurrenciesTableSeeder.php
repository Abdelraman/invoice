<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrenciesTableSeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            [
                'ar' => ['name' => 'ريال سعودي', 'code' => 'ر س',],
                'en' => ['name' => 'saudi reyial', 'code' => 'sar',],
                'decimal_places' => 2,
            ],
            [
                'ar' => ['name' => 'دينار كويتي', 'code' => 'د ك',],
                'en' => ['name' => 'Kuwait dinar', 'code' => 'kwd',],
                'decimal_places' => 3,
            ],
            [
                'ar' => ['name' => 'دولار أمريكي', 'code' => 'دولار',],
                'en' => ['name' => 'American dollar', 'code' => 'usd',],
                'decimal_places' => 2,
            ],
            [
                'ar' => ['name' => 'جنيه مصري', 'code' => 'ج م',],
                'en' => ['name' => 'egyptian pound', 'code' => 'egp',],
                'decimal_places' => 2,
            ],
            [
                'ar' => ['name' => 'درهم مغربي', 'code' => 'د م',],
                'en' => ['name' => 'moroccan dir-ham', 'code' => 'mad',],
                'decimal_places' => 2,
            ],
        ];

        foreach ($currencies as $currency) {

            Currency::create($currency);

        }//end of for each

    }//end of run

}//end of seeder
