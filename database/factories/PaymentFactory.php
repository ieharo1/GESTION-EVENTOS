<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'amount' => fake()->randomFloat(2, 10, 100),
            'payment_method' => fake()->randomElement(['credit_card', 'paypal', 'cash']),
            'status' => fake()->randomElement(['pending', 'completed', 'failed']),
            'payment_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}