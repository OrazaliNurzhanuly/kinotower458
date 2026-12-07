<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->words(fake()->numberBetween(1, 3), true)),
            'country_id' => Country::inRandomOrder()->value('id'),
            'duration' => fake()->numberBetween(80, 180),
            'year_of_issue' => fake()->numberBetween(1980, (int) date('Y')),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.com/video/'.fake()->uuid(),
        ];
    }
}
