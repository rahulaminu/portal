<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => fake()->words(2, true),
            'url' => 'https://uniga.ac.id',
            'group' => SiteLink::GROUP_FOOTER,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
