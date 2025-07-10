<?php

declare(strict_types=1);

namespace App\Events;

enum PlayerEvent: string
{
    case SongStarted = 'song-started';
}
