<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;
use App\Models\Task;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{

    protected $comment = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_users' => User::factory(),
            'id_tasks' => Task::factory(),
            'description_comment' => fake()->colorName
        ];
    }
}
