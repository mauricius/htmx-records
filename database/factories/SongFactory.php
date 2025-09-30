<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Song>
 */
final class SongFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'url' => $this->faker->url(),
            'duration' => $this->faker->numerify('#:##'),
            'album_id' => Album::factory(),
            'artist_id' => fn (array $attributes) => Album::find($attributes['album_id'])->artist_id,
        ];
    }
}
