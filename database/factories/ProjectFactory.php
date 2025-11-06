<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'tech' => implode(', ', $this->faker->randomElements(['Laravel', 'Vue', 'React', 'Tailwind', 'PHP', 'SQLite'], 2)),
            'link' => $this->faker->optional()->url(),
        ];
    }
}
