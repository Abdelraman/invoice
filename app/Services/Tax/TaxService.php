<?php

namespace App\Services\Tax;

use App\Contracts\TaxCalculatorInterface;

class TaxService
{
    public function __construct(
        private array $calculators
    )
    {
    }

    public function calculateTotalTax(float $subtotal): float
    {
        $totalTax = 0.0;

        foreach ($this->calculators as $calculator) {
            $totalTax += $calculator->calculate($subtotal);
        }

        return round($totalTax, 2);

    }//end of calculateTotalTax

    public function calculateTaxBreakdown(float $subtotal): array
    {
        $breakdown = [];

        foreach ($this->calculators as $calculator) {
            $taxName = $this->getTaxName($calculator);
            $breakdown[$taxName] = round($calculator->calculate($subtotal), 2);
        }

        return $breakdown;

    }//end of calculateTaxBreakdown

    private function getTaxName(TaxCalculatorInterface $calculator): string
    {
        $className = get_class($calculator);
        $shortName = substr($className, strrpos($className, '\\') + 1);

        // Convert PascalCase to readable format
        return preg_replace('/([a-z])([A-Z])/', '$1 $2', $shortName);
    }

}//end of service
