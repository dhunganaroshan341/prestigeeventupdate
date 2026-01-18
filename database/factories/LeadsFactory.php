<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Leads;

class LeadsFactory extends Factory
{
    protected $model = Leads::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'phone' => $this->faker->numerify('##########'),
            'email' => $this->faker->safeEmail,
            'age' => $this->faker->numberBetween(18, 80),
            'father_name' => $this->faker->name('male'),
            'father_age' => $this->faker->numberBetween(40, 80),
            'mother_name' => $this->faker->name('female'),
            'mother_age' => $this->faker->numberBetween(35, 75),
            'occupation_type' => $this->faker->randomElement(['job', 'business']),
            'occupation_name' => $this->faker->company,
            'married_status' => $this->faker->boolean(70), // 70% chance married
            'wife_name' => $this->faker->name('female'),
            'wife_age' => $this->faker->numberBetween(18, 70),
            'wife_qualification' => $this->faker->word,
        ];
    }
}
