<?php

namespace App\Services\Tax\Calculators;

use App\Contracts\TaxCalculatorInterface;

class VATCalculator implements TaxCalculatorInterface
{
    /**
     * Calculate VAT at 15% of the subtotal.
     *
     * @param float $amount The subtotal amount
     * @return float The VAT amount (15% of subtotal)
     */
    public function calculate(float $amount): float
    {
        return $amount * 0.15;
    }
}
