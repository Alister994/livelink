<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        $username = fake()->unique()->userName();
        return [
            'user_id' => User::factory(),
            'username' => $username,
            'bio' => fake()->optional(0.7)->sentence(12),
            'website' => fake()->optional(0.3)->url(),
            'location' => fake()->optional(0.4)->city(),
        ];
    }
}
