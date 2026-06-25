<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        // Realistic rating distribution: 40% -> 5, 30% -> 4, 20% -> 3, 10% -> 1-2
        $r = rand(1, 100);
        if ($r <= 40) {
            $rating = 5;
        } elseif ($r <= 70) {
            $rating = 4;
        } elseif ($r <= 90) {
            $rating = 3;
        } else {
            $rating = rand(1, 2);
        }

        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->faker->optional(0.8)->sentences(rand(1, 3), true),
            'created_at' => $this->faker->dateTimeBetween('-1 years', 'now'),
        ];
    }
}
