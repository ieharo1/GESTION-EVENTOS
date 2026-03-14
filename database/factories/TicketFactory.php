<?php

namespace Database\Factories;

use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'attendee_id' => Attendee::factory(),
            'ticket_number' => fake()->unique()->uuid(),
            'price' => fake()->randomFloat(2, 10, 100),
            'status' => fake()->randomElement(['active', 'used', 'cancelled']),
        ];
    }
}