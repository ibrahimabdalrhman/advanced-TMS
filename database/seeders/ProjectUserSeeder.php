<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user1 = User::firstOrCreate(
            ['email' => 'ibrahim@gmail.com'],
            ['name' => 'Ibrahim', 'password' => bcrypt('ibrahim')]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'nour@gmail.com'],
            ['name' => 'nour', 'password' => bcrypt('nour123')]
        );
        $user3 = User::firstOrCreate(
            ['email' => 'ahmed@example.com'],
            ['name' => 'ahmed', 'password' => bcrypt('ahmed123')]
        );

        // Example projects
        $project1 = Project::firstOrCreate(['name' => 'Project A']);
        $project2 = Project::firstOrCreate(['name' => 'Project B']);
        $project3 = Project::firstOrCreate(['name' => 'Project C']);

        $project1->users()->syncWithoutDetaching([
            $user1->id => ['role' => 'admin'],
            $user2->id => ['role' => 'manager'],
            $user3->id => ['role' => 'user'],
        ]);

        $project2->users()->syncWithoutDetaching([
            $user1->id => ['role' => 'admin'],
            $user3->id => ['role' => 'user'],
        ]);
        
        $project3->users()->syncWithoutDetaching([
            $user3->id => ['role' => 'admin'],
        ]);

    }
}
