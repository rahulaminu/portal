<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => Post::TYPE_NEWS,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'category' => fake()->randomElement(['Akademik', 'Riset & Inovasi', 'Kemahasiswaan', 'Kemitraan']),
            'excerpt' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'image_path' => '/images/berita-default.svg',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn () => [
            'type' => Post::TYPE_ANNOUNCEMENT,
            'category' => fake()->randomElement(['Penting', 'Beasiswa', 'Akademik']),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
