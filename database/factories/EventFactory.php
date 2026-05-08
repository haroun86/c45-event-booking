<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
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
        return [
            'category_id' => Category::inRandomOrder()->first()->id, // صحيح
            'title'           => fake()->sentence(),
            'description'     => fake()->paragraph(),
            'start_date'      => fake()->dateTimeBetween(now(), '+1 month'),
            'end_date'        => fake()->dateTimeBetween('+1 week', '+1 month'),
            'price'           => fake()->randomFloat(2, 10, 100),
            'available_seats' => fake()->numberBetween(1, 100),
            'image'           => fake()->imageUrl(),
            'is_active'       => fake()->boolean(90),
        ];
    }
}
