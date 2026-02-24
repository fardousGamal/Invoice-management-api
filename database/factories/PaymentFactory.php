<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => 1,
            'invoice_id' => 1,
            'amount' => $this->faker->randomFloat(2, 500, 2000),
            'payment_method' => PaymentMethod::Cash,
            'reference_number' => strtoupper($this->faker->bothify('REF-#####')),
            'paid_at' => now(),
        ];
    }
}
