<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Update Password
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    @fragment('password-form')
        <form hx-put="{{ route('password.update') }}" hx-target="this" hx-swap="outerHTML" class="mt-6 space-y-6">
            @csrf

            <div>
                <x-forms.input-label for="update_password_current_password" value="Current Password" />
                <x-forms.text-input id="update_password_current_password" name="current_password" type="password"
                    class="mt-1 block w-full {{ $errors->has('current_password') ? 'outline-red-500' : 'outline-white/10' }}"
                    autocomplete="current-password" required />
                @if ($errors->has('current_password'))
                    <x-forms.input-error :messages="$errors->get('current_password')" class="mt-2" />
                @endif
            </div>

            <div>
                <x-forms.input-label for="update_password_password" value="New Password" />
                <x-forms.text-input id="update_password_password" name="password" type="password"
                    class="mt-1 block w-full {{ $errors->has('password') ? 'outline-red-500' : 'outline-white/10' }}"
                    autocomplete="new-password" required
                    hx-post="{{ route('password.strength') }}"
                    hx-trigger="input changed delay:300ms" hx-target="#password-feedback" hx-swap="innertHTML"
                />
                @if ($errors->has('password'))
                    <x-forms.input-error :messages="$errors->get('password')" class="mt-2" />
                @endif
                <div id="password-feedback" class="pt-2"></div>
            </div>

            <div>
                <x-forms.input-label for="update_password_password_confirmation" value="Confirm Password" />
                <x-forms.text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                    class="mt-1 block w-full {{ $errors->has('password_confirmation') ? 'outline-red-500' : 'outline-white/10' }}"
                    autocomplete="new-password" required />
                @if ($errors->has('password_confirmation'))
                    <x-forms.input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                @endif
            </div>

            <div class="flex items-center gap-4">
                <x-buttons.primary-button>Save</x-buttons.primary-button>

                @if (isset($status) && $status === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600 dark:text-gray-400">Saved.</p>
                @endif
            </div>
        </form>
    @endfragment
</section>
