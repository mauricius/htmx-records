<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Anonymize Songs
    |--------------------------------------------------------------------------
    |
    | This option changes the url of the songs to point to royalty-free
    | songs, instead of the real mp3 songs that are supposed to
    | be in the albums folder.
    |
    */

    'anonymize' => env('ANONYMIZE', true),
];
