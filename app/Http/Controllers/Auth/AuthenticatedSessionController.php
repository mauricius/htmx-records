<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Mauricius\LaravelHtmx\Http\HtmxResponseClientRefresh;

final class AuthenticatedSessionController
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View|string
    {
        if ($request->header('HX-Request')) {
            return Blade::render('components.modal', [
                'title' => 'Login',
                'padded' => true,
                'slot' => view('partials.login-form'),
            ]);
        }

        return view('pages.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): View|HtmxResponseClientRefresh
    {
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return view('partials.login-form', [
                'errors' => new MessageBag([
                    'email' => 'These credentials do not match our records.',
                ]),
                'input' => $request->input(),
            ]);
        }

        $request->session()->regenerate();

        return new HtmxResponseClientRefresh;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
