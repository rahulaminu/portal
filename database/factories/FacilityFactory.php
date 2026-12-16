<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Fasilitas '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'category' => fake()->randomElement(['Akademik', 'Riset', 'Kemahasiswaan', 'Ibadah']),
            'location' => 'Kampus I Tarogong Kaler',
            'description' => fake()->sentence(14),
            'icon' => 'apartment',
            'image_path' => '/images/fasilitas-default.svg',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
