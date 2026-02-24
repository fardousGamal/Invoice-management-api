<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 1000, 10000);
        $tax_amount = $subtotal * 0.15;
        return [
            'tenant_id' => 1,
            'contract_id' => 1,
            'invoice_number' => 'INV-001-202602-0001',
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'total' => $subtotal + $tax_amount,
            'status' => InvoiceStatus::Pending,
            'due_date' => now()->addDays(15),
        ];
    }
}
