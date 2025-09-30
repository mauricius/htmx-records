<form id="login-form" hx-post="{{ route('login') }}" hx-target="this" hx-swap="this" autocomplete="off">
    @csrf
    <!-- Email Address -->
    <div>
        <x-forms.input-label for="email" :value="__('Email')" />
        <x-forms.text-input id="email"
            class="block mt-1 w-full {{ $errors->has('email') ? 'outline-red-500' : 'outline-white/10' }}" type="email"
            name="email" :value="$input['email'] ?? ''" required autofocus autocomplete="username" />
        @if ($errors->has('email'))
            <x-forms.input-error :messages="$errors->get('email')" class="mt-2" />
        @endif
    </div>

    <!-- Password -->
    <div class="mt-4">
        <x-forms.input-label for="password" :value="__('Password')" />

        <x-forms.text-input id="password"
            class="block mt-1 w-full {{ $errors->has('password') ? 'outline-red-500' : 'outline-white/10' }}"
            type="password" name="password" required autocomplete="current-password" />
        @if ($errors->has('password'))
            <x-forms.input-error :messages="$errors->get('password')" class="mt-2" />
        @endif
    </div>

    <!-- Remember Me -->
    <div class="block mt-4">
        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox"
                class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                name="remember">
            <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
        </label>
    </div>

    <div class="flex items-center justify-end mt-4">
        @if (Route::has('register'))
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                href="{{ route('register') }}">
                Don't you have an account? Register
            </a>
        @endif

        <x-buttons.primary-button type="submit" class="ms-3 cursor-pointer">
            Log in
        </x-buttons.primary-button>
    </div>
</form>
