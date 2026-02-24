<?php
namespace App\Services;
class TaxService {
    public function __construct(private array $calculators) {}

    public function calculateTotalTax(float $subtotal): float {
        return array_reduce($this->calculators, fn($sum, $calc) => $sum + $calc->calculate($subtotal), 0.0);
    }
}
