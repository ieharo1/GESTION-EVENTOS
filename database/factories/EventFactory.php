<?php

namespace Database\Factories;

use App\Models\Organizer;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'event_date' => fake()->dateTimeBetween('now', '+3 months'),
            'location' => fake()->city(),
            'organizer_id' => Organizer::factory(),
            'price' => fake()->randomFloat(2, 10, 100),
            'capacity' => fake()->numberBetween(50, 500),
            'is_published' => fake()->boolean(),
        ];
    }
}