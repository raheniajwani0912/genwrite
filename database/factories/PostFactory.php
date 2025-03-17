<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence,
            'excerpt' => fake()->word(),
            'body' => fake()->paragraphs(random_int(1,4),true),
            'category_id' => Category::all('id')->random()->id,
            'comment_id' => Comment::all('id')->random()->id,
            'thumbnail' => 'thumbnails/' . random_int(1,5) . ".jpg"
        ];
    }
}
