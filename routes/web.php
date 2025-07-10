<?php

declare(strict_types=1);

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordStrengthController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserAvatarController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/up', fn (): string => 'Up!')->name('up');

Route::get('/artists', [ArtistController::class, 'index'])
    ->name('artists.index');

Route::get('/artists/{id}', [ArtistController::class, 'show'])
    ->whereNumber('id')
    ->name('artists.show');

Route::get('/albums', [AlbumController::class, 'index'])
    ->name('albums.index');

Route::get('/albums/{id}', [AlbumController::class, 'show'])
    ->whereNumber('id')
    ->name('albums.show');

Route::get('/search/form', [SearchController::class, 'form'])->name('search.form');
Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile/avatar', [UserAvatarController::class, 'show'])->name('profile.avatar.show');
    Route::post('/profile/avatar', [UserAvatarController::class, 'update'])->name('profile.avatar.update');

    Route::post('/password/strength', PasswordStrengthController::class)->name('password.strength');

    Route::get('/player/song/{id}/play', [PlayerController::class, 'song'])
        ->whereNumber('id')
        ->name('player.song.play');

    Route::get('/player/album/{albumId}/songs/{songId}/play', [PlayerController::class, 'album'])
        ->whereNumber('albumId')
        ->whereNumber('songId')
        ->name('player.album.song.play');

    Route::delete('/player', [PlayerController::class, 'close'])
        ->name('player.close');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::delete('/notifications/{id}', [NotificationController::class, 'delete'])->name('notifications.delete');
    Route::delete('/notifications', [NotificationController::class, 'clear'])->name('notifications.clear');
});

require __DIR__.'/auth.php';
