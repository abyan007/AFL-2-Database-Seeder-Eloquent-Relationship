<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExperienceFactory extends Factory
{
    protected $model = Experience::class;

    public function definition(): array
    {
        $start = $this->faker->numberBetween(2015, 2022);
        $end = $this->faker->optional()->numberBetween($start, 2025);

        return [
            'company' => $this->faker->company(),
            'position' => $this->faker->jobTitle(),
            'start_year' => $start,
            'end_year' => $end,
            'description' => $this->faker->paragraph(),
        ];
    }
}
