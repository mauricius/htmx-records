<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $files = File::allFiles(database_path('fixtures'));
        $anonymize = Config::get('songs.anonymize', false);

        foreach ($files as $file) {
            if (Str::endsWith($file->getFilename(), '.json')) {
                $this->importFixture($file->getPathname(), $anonymize);
            }
        }
    }

    private function importFixture(string $fixture, bool $anonymize): void
    {
        $content = File::json($fixture);

        $artistId = DB::table('artists')->insertGetId([
            'name' => $content['artist']['name'],
            'image' => $content['artist']['image'],
            'biography' => $content['artist']['biography'] ?? null,
            'bandcamp' => $content['artist']['bandcamp'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($content['albums'] as $album) {
            $albumId = DB::table('albums')->insertGetId([
                'name' => $album['name'],
                'image' => $album['image'],
                'genre' => $album['genre'],
                'year' => $album['year'],
                'artist_id' => $artistId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($album['songs'] as $i => $song) {
                $track = Str::padLeft((string) $i + 1, 2, '0');

                DB::table('songs')->insert([
                    'name' => $song['name'],
                    'url' => $anonymize
                        ? 'static/songs/song'.random_int(1, 4).'.mp3'
                        : sprintf('static/songs/albums/%s - %s/%s %s.mp3', $content['artist']['name'], $album['name'], $track, $song['name']),
                    'duration' => $song['duration'],
                    'number' => $i + 1,
                    'artist_id' => $artistId,
                    'album_id' => $albumId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
