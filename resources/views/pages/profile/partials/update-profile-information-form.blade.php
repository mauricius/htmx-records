<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Profile Information
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Update your account's profile information and email address.
        </p>
    </header>

    @fragment('profile-form')
        <form hx-patch="{{ route('profile.update') }}" hx-target="this" hx-swap="outerHTML" class="mt-6 space-y-6">
            <div>
                <x-forms.input-label for="name" value="Name" />
                <x-forms.text-input id="name" name="name" type="text"
                    class="mt-1 block w-full {{ $errors->has('name') ? 'outline-red-500' : 'outline-white/10' }}"
                    :value="$input['name'] ?? $user->name" required autofocus autocomplete="name" />
                @if($errors->has('name'))
                    <x-forms.input-error :messages="$errors->get('name')" class="mt-2" />
                @endif
            </div>

            <div>
                <x-forms.input-label for="email" value="Email" />
                <x-forms.text-input id="email" name="email" type="email"
                    class="mt-1 block w-full {{ $errors->has('email') ? 'outline-red-500' : 'outline-white/10' }}"
                    :value="$input['email'] ?? $user->email" required autocomplete="username" />
                @if($errors->has('email'))
                    <x-forms.input-error :messages="$errors->get('email')" class="mt-2" />
                @endif
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Save</x-primary-button>

                @if (isset($status) && $status === 'profile-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600 dark:text-gray-400"
                    >Saved</p>
                @endif
            </div>
        </form>
    @endfragment
</section>
