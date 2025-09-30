 <form id="register-form" hx-post="{{ route('register') }}" hx-target="this" hx-swap="outerHTML">
    @csrf

    <!-- Name -->
    <div>
        <x-forms.input-label for="name" value="Name" />
        <x-forms.text-input id="name"
            class="block mt-1 w-full {{ $errors->has('name') ? 'outline-red-500' : 'outline-white/10' }}" type="text"
            name="name" :value="$input['name'] ?? ''" required autofocus autocomplete="name" />
         @if ($errors->has('name'))
             <x-forms.input-error :messages="$errors->get('name')" class="mt-2" />
         @endif
     </div>

    <!-- Email Address -->
    <div class="mt-4">
        <x-forms.input-label for="email" value="Email" />
        <x-forms.text-input id="email"
             class="block mt-1 w-full {{ $errors->has('email') ? 'outline-red-500' : 'outline-white/10' }}"
             type="email" name="email" :value="$input['email'] ?? ''" required autocomplete="username" />
        @if($errors->has('email'))
            <x-forms.input-error :messages="$errors->get('email')" class="mt-2" />
        @endif
    </div>

    <!-- Password -->
    <div class="mt-4">
        <x-forms.input-label for="password" value="Password" />

        <x-forms.text-input id="password"
            class="block mt-1 w-full {{ $errors->has('password') ? 'outline-red-500' : 'outline-white/10' }}"
            type="password" name="password" required autocomplete="new-password" />

        <x-forms.input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Confirm Password -->
    <div class="mt-4">
        <x-forms.input-label for="password_confirmation" value="Confirm Password" />

        <x-forms.text-input id="password_confirmation"
            class="block mt-1 w-full {{ $errors->has('password_confirmation') ? 'outline-red-500' : 'outline-white/10' }}"
            type="password" name="password_confirmation" required autocomplete="new-password" />

        <x-forms.input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end mt-4">
        <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
            href="{{ route('login') }}">
            Already registered?
        </a>

        <x-buttons.primary-button class="ms-4 cursor-pointer">
            Register
        </x-buttons.primary-button>
    </div>
 </form>
