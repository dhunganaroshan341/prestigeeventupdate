<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Children;
use App\Models\Leads;

class ChildrenFactory extends Factory
{
    protected $model = Children::class;

    public function definition(): array
    {
        return [
            'lead_id' => Leads::factory(), // uses the correct singular lead() relationship
            'name' => $this->faker->name,
            'gender' => $this->faker->randomElement(['male', 'female']),
            'age' => $this->faker->numberBetween(1, 40),
            'location' => $this->faker->city,
            'qualification' => $this->faker->word,
            'married' => $this->faker->boolean(20),
        ];
    }
}
