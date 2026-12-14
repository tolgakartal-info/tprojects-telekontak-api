<?php

namespace Database\Factories;

use App\Models\Auth;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuthFactory extends Factory
{
    protected $model = Auth::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
        ];
    }
}
