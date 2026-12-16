<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->sentence(4),
            'subtitle' => fake()->sentence(3),
            'content' => fake()->paragraphs(3, true),
            'meta' => [],
            'image_path' => '/images/rektor.svg',
            'is_published' => true,
        ];
    }
}
