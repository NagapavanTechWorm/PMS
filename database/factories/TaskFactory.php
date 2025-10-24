<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraphs(2, true),
            'image_path' => $this->faker->imageUrl(640, 480, 'tasks', true),
            'status' => $this->faker->randomElement(['pending', 'in_progress', 'completed']),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'due_date' => $this->faker->dateTimeBetween('now', '+2 months'),
            'assigned_user_id' => User::factory(),
            'project_id' => Project::factory(),
            'category_id' => Category::factory(),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }
}
