<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'PHP',
            'Laravel',
            'Vue.js',
            'React',
            'Node.js',
            'MySQL',
            'Docker'
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'name' => $skill
            ]);
        }
    }
}