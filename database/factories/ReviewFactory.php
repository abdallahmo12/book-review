<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-2 years');

        return [
            'book_id' => null,
            'review' => fake()->text(255),
            'rating' => fake()->numberBetween(1, 5),
            'created_at' => $createdAt,
            'updated_at' => fake()->dateTimeBetween($createdAt , 'now'),
        ];
    }
    public function goodRating()
    {
        return $this->state( function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(4, 5),
            ];
        });
    }

    public function badRating()
    {
        return $this->state( function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(1, 2),
            ];
        });

    }
    public function averageRating()
    {
        return $this->state( function (array $attributes) {
            return [
                'rating' => fake()->numberBetween(3, 4),
            ];
        });
    }
}
