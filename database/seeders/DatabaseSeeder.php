<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::factory(10)->create();
        Category::factory(10)->create();
        Project::factory(10)->create();
        Task::factory(20)->create();
        Client::factory(10)->create();
    }
}
