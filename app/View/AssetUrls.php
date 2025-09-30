<?php

declare(strict_types=1);

namespace App\View;

final class AssetUrls
{
    public static function artistImage(string $image): string
    {
        return asset('static/images/artists/' . $image);
    }

    public static function albumImage(string $image): string
    {
        return asset('static/images/albums/' . $image);
    }
}
