<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'badge' => 'Informasi Kampus',
            'title' => fake()->sentence(6),
            'subtitle' => fake()->sentence(16),
            'button_label' => 'Jelajahi Program Studi',
            'button_url' => '/program-studi',
            'image_path' => '/images/hero-kampus.svg',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
