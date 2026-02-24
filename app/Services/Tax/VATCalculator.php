<?php
namespace App\Services\Tax;

use App\Contracts\TaxCalculatorInterface;

class VATCalculator implements TaxCalculatorInterface
{

    public function calculate(float $amount): float
    {
        return $amount * 0.15;
    }
}
