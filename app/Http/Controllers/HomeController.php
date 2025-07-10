<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Contracts\View\View;

final class HomeController
{
    public function __invoke(): View
    {
        $albums = Album::with('artist')
            ->orderByRaw('RANDOM()')
            ->limit(4)
            ->get();

        return view('pages.home', [
            'albums' => $albums,
        ]);
    }
}
