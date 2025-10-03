<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Album>
 */
final class AlbumFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'image' => 'some-image.jpg',
            'genre' => $this->faker->word(),
            'year' => (string) $this->faker->year(),
            'artist_id' => Artist::factory(),
        ];
    }
}
