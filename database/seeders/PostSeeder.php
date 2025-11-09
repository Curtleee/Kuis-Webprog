<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\Writer;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $fixedPosts = [
            'interactive-multimedia' => [
                'Human and Computer Interaction',
                'User Experience',
                'User Experience for Digital Immersive Technology',
            ],
            'software-engineering' => [
                'Pattern Software Design',
                'Agile Software Development',
                'Code Reengineering',
            ],
        ];

        foreach ($fixedPosts as $slug => $titles) {
            $category = Category::where('slug', $slug)->first();

            foreach ($titles as $i => $title) {
                Post::updateOrCreate(
                    ['slug' => Str::slug($title . '-' . Str::random(6))],
                    [
                        'category_id' => $category->id,
                        'writer_id' => Writer::inRandomOrder()->first()->id,
                        'title' => $title,
                        'excerpt' => "Overview of $title in the {$category->name} track.",
                        'body' => "<p>This section covers in-depth material on <strong>$title</strong> with examples and exercises.</p>",
                        'published_at' => now()->subDays(7 - $i),
                        'is_popular' => in_array($i, [0, 2]),
                    ]
                );
            }
        }

        Post::factory(6)->create();
    }
}
