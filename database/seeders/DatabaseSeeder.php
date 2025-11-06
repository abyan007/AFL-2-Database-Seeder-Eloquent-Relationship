<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Project;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        
        $user = User::factory()->create([
            'name' => 'Muhammad Abyan',
            'email' => 'abyan@example.com',
        ]);

        
        $skills = Skill::factory()->count(6)->create();

        
        $projects = Project::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        foreach ($projects as $project) {
            $attach = $skills->random(rand(1, 3))->pluck('id')->toArray();
            $project->skills()->sync($attach);
            
            $project->update([
                'image' => 'https://picsum.photos/seed/project' . $project->id . '/800/450',
            ]);
        }

        
        Experience::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        
        User::factory()->count(2)->create();
    }
}
