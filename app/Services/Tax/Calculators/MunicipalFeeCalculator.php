<?php

namespace App\Services\Tax\Calculators;

use App\Contracts\TaxCalculatorInterface;

class MunicipalFeeCalculator implements TaxCalculatorInterface
{
    public function calculate(float $amount): float
    {
        return $amount * 0.025;
    }//end of calculate

}//end of class
