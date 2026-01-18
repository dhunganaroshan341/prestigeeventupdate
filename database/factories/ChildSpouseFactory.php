<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ChildSpouse;
use App\Models\Children;

class ChildSpouseFactory extends Factory
{
    protected $model = ChildSpouse::class;

    public function definition(): array
    {
        return [
            'child_id' => Children::factory(), // auto create child if not passed
            'spouse_name' => $this->faker->name,
            'age' => $this->faker->numberBetween(18, 70),
            'qualification' => $this->faker->word,
        ];
    }
}
