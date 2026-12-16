<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Program Studi '.fake()->unique()->words(2, true);

        return [
            'code' => strtoupper(fake()->unique()->bothify('PRG-###')),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'faculty' => fake()->randomElement(['Fakultas Ekonomi', 'Fakultas Teknik', 'Fakultas MIPA', 'Program Pascasarjana']),
            'degree' => fake()->randomElement(['S1', 'S2', 'Profesi']),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik']),
            'description' => fake()->sentence(14),
            'icon' => 'school',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
