<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role_label' => 'Alumni 2025 — Manajemen',
            'quote' => fake()->sentence(18),
            'photo_path' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
