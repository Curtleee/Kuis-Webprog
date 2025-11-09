<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Writer;

class WriterFactory extends Factory
{
    protected $model = Writer::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'photo_url' => $this->faker->imageUrl(200, 200, 'people', true),
            'bio' => $this->faker->paragraph(),
        ];
    }
}
