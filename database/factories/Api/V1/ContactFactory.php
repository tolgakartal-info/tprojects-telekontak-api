<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        $name = fake()->name();

        return [
            'user_id' => User::factory(),
            'contact_user_id' => null,
            'name' => $name,
            'username' => fake()->unique()->userName(),
            'phone_number' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'avatar_url' => fake()->imageUrl(200, 200, 'people'),
            'is_blocked' => false,
        ];
    }

    public function blocked(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_blocked' => true,
        ]);
    }
}