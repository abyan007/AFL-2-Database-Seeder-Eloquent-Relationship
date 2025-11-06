<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    protected $model = Skill::class;

    public function definition(): array
    {
        $levels = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];

        return [
            'name' => $this->faker->randomElement(['PHP', 'Laravel', 'MySQL', 'JavaScript', 'HTML', 'CSS']),
            'level' => $this->faker->randomElement($levels),
            'description' => $this->faker->sentence(),
        ];
    }
}
