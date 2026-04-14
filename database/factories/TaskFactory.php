<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $task = Task::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_title' => fake()->country,
            'description' => fake()->sentence(3),
            'created_at' => fake()->date,
            'deadline' => fake()->date,
            'created_by' => User::factory()
        ];
    }
}
