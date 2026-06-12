<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::factory(5)->create();

        $categories->each(function ($category) {
            $posts = Post::factory(rand(5, 10))->create([
                'category_id' => $category->id
            ]);

            $posts->each(function ($post) {
                Comment::factory(rand(2, 5))->create([
                    'post_id' => $post->id
                ]);
            });
        });
    }
}