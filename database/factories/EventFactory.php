<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $events = [
            'Sunday Worship Service',
            'Bible Study',
            'Youth Fellowship',
            'Prayer Meeting',
            'Choir Practice',
            'Community Outreach',
            'Marriage Seminar',
            'Baptism Service',
            'Harvest Festival',
            'Christmas Celebration',
        ];

        return [
            'name' => fake()->randomElement($events),
            'date' => fake()->dateTimeBetween('-1 month', '+3 months'),
            'location' => fake()->randomElement(['Main Sanctuary', 'Fellowship Hall', 'Youth Center', 'Outdoor Grounds']),
            'description' => fake()->sentence(),
        ];
    }
}
