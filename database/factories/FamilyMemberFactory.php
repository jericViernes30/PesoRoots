<?php

namespace Database\Factories;

use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FamilyMember>
 */
class FamilyMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->optional()->firstName(),
            'last_name' => fake()->lastName(),
            'birthdate' => fake()->dateTimeBetween('-80 years', '-1 year'),
            'gender' => fake()->randomElement(['male', 'female', 'prefer_not_to_say']),
            'relationship' => fake()->randomElement([
                'father',
                'mother',
                'child',
                'spouse',
                'sibling',
                'grandparent',
                'guardian',
                'other',
            ]),
            'contact_number' => fake()->optional()->phoneNumber(),
            'occupation' => fake()->optional()->jobTitle(),
            'employment_status' => fake()->randomElement([
                'employed',
                'self_employed',
                'unemployed',
                'student',
            ]),
            'monthly_income' => fake()->optional()->randomFloat(2, 0, 250000),
        ];
    }
}
