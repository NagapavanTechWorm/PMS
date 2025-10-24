<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Client;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories.Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-6 months', 'now');
        $endDate = $this->faker->dateTimeBetween($startDate, '+1 year');

        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraphs(3, true),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $this->faker->randomElement([
                'pending', 'on_hold', 'in_progress', 'completed', 'cancelled'
            ]),
            'image_path' => $this->faker->imageUrl(640, 480, 'business', true),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
            'client_id' => Client::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
