<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /*$role = fake()->randomElement(['Agent', 'User']);

        return [
            'name' => fake()->name(),
            'role' => $role,
            'status' => 'Active',
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ];*/

        return [
            'name' => 'Agent',
            'role' => 'Agent',
            'company_id'    => $company?->id,
            'email' => 'agent@admin.com',
            'password' => Hash::make('agent123456'),
            'created_by' => 2,
            'updated_by' => 2,
        ];

        return [
            'name' => 'User',
            'role' => 'User',
            'company_id'    => $company?->id,
            'email' => 'user@admin.com',
            'password' => Hash::make('user123456'),
            'created_by' => 2,
            'updated_by' => 2,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
