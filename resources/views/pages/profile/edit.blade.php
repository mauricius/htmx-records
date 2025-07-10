@section('title', 'Profile')

<x-app-layout>
    <div class="py-12">
        <div class="max-w-screen-lg mx-auto space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('pages.profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('pages.profile.partials.upload-avatar-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('pages.profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
