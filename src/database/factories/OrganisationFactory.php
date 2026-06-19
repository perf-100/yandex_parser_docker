<?php

namespace Database\Factories;

use App\Enums\ParseStatus;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Organisation>
 */
class OrganisationFactory extends Factory
{
    protected $model = Organisation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->company(),
            'yandex_url' => fake()->url(),
            'rating' => fake()->randomFloat(1, 1, 5),
            'reviews_count' => fake()->numberBetween(0, 600),
            'ratings_count' => fake()->numberBetween(0, 600),
            'parse_status' => ParseStatus::IDLE,
            'parse_message' => null,
            'last_parsed_at' => null,
        ];
    }
}

