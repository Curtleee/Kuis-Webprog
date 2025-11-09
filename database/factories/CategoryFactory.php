<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory {
    protected $model = Category::class;
    public function definition(): array {
        $name = $this->faker->unique()->randomElement([
            'Interactive Multimedia','Software Engineering'
        ]);
        return ['name'=>$name,'slug'=>Str::slug($name)];
    }
}
