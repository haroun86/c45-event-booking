<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. جلب الحد الأقصى للسعر والمقاعد لتجنب القيم الفارغة
        $maxSeats = Event::max('available_seats') ?: 10;
        $eventPrice = Event::inRandomOrder()->first()?->price ?: 100;

        // 2. توليد الكمية أولاً
        $quantity = fake()->numberBetween(1, $maxSeats);
        return [
            'event_id' => Event::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'quantity' => $quantity,
            // 3. حساب السعر الإجمالي (الكمية × سعر الحدث)
            'total_price' => $quantity * $eventPrice,
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
