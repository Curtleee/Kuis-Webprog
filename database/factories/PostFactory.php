<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory {
    protected $model = Post::class;
    
    public function definition(): array {
        return [
            'category_id'=>Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'writer_id'=>Writer::inRandomOrder()->first()?->id ?? Writer::factory(),
            'title'=>$title,
            'slug'=>Str::slug($title.'-'.Str::random(6)),
            'excerpt'=>$this->faker->paragraph(),
            'body'=>$this->faker->paragraphs(6, true),
            'published_at'=>$this->faker->dateTimeBetween('-30 days','now'),
            'is_popular'=>$this->faker->boolean(30),
        ];
    }
}

