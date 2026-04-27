<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $clients = User::where('role', 'client')->get();

        foreach ($clients as $client) {
            Project::factory()->count(3)->create([
                'client_id' => $client->id,
                'status' => 'open'
            ]);
        }
    }
}