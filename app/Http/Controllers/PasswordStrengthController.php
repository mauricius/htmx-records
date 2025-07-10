<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use ZxcvbnPhp\Zxcvbn;

final class PasswordStrengthController
{
    public function __invoke(Request $request): View|string
    {
        $password = $request->input('password');

        if ($password === null || $password === '') {
            return '';
        }

        $userData = [
            $request->user()->name,
            $request->user()->email,
        ];

        $zxcvbn = new Zxcvbn();

        $result = $zxcvbn->passwordStrength($password, $userData);

        return Blade::render('components.password-strength', [
            'percent' => (100 / 4) * $result['score'],
            'suggestions' => $result['feedback']['suggestions'] ?? [],
            'level' => match ($result['score']) {
                0 => 'very weak',
                1 => 'weak',
                2 => 'fair',
                3 => 'medium',
                4 => 'strong',
            },
        ]);
    }
}
