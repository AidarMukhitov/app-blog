<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition()
    {
        return [
            'post_id' => \App\Models\Post::factory(),
            'author' => $this->faker->name(),
            'content' => $this->faker->paragraph(),
        ];
    }
}