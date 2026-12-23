<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        return [
            'User_ID' => (string) Str::uuid(),
            'First_Name' => fake()->firstName(),
            'Middle_Name' => fake()->optional()->firstName(),
            'Surname' => fake()->lastName(),
            'Suffix_Name' => null,
            'Email' => fake()->unique()->safeEmail(),
            'User_Address' => fake()->address(),
            'Phone_Number' => fake()->phoneNumber(),
            'Password' => static::$password ??= 'password',
            'User_Role_ID' => 'ldmed_employee',
            'LGU_ID' => null,
            'Account_Status' => 'Active',
        ];
    }

}
