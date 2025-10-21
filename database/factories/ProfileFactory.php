<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Profile::class;
    public function definition(): array
    {
        return [
            //
             'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'location' => $this->faker->city(),
            'skills' => ['PHP', 'Laravel'], // simple default
            'experience_years' => $this->faker->numberBetween(0, 10),
            'hourly_rate' => $this->faker->randomFloat(2, 10, 100),
        ];
    }
}
