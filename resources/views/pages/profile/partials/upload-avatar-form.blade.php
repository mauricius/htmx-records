@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.css"
        integrity="sha512-zxBiDORGDEAYDdKLuYU9X/JaJo/DPzE42UubfBw9yg8Qvb2YRRIQ8v4KsGHOx2H1/+sdSXyXxLXv5r7tHc9ygg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"
        integrity="sha512-Gs+PsXsGkmr+15rqObPJbenQ2wB3qYvTHuJO6YJzPe/dTLvhy0fmae2BcnaozxDo5iaF8emzmCZWbQ1XXiX2Ig=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Upload Avatar
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Upload and change your Avatar.
            <img class="mt-2 rounded-full w-16 h-16" src="{{ Auth::user()->getAvatarUrl() }}" alt="Current Avatar"
                x-on:avatar-updated.camel.window="$el.src = $event.detail">
        </p>
    </header>

    <div class="flex items-center justify-center text-gray-500 mt-6">
        <div class="w-full">
            <div
                class="w-full max-w-2xl p-8 mx-auto border-2 border-dashed hover:border-pink-500 transition ease-in-out duration-300 rounded-lg relative">

                <div x-data="croppie" x-init="initCroppie()" class="active:shadow-sm active:border-blue-500">
                    <div x-show="!showCroppie && !hasImage">
                        <input type="file" id="fileinput" name="fileinput" accept="image/*"
                            class="absolute inset-0 z-50 m-0 p-0 w-full h-full outline-none opacity-0" x-ref="input"
                            x-on:change="updatePreview()" x-on:dragover="$el.classList.add('border-blue-500')"
                            x-on:dragleave="$el.classList.remove('border-blue-500')"
                            x-on:drop="$el.classList.remove('border-blue-500')" />

                        <div class="flex flex-col space-y-2 items-center justify-center">
                            <label for="fileinput" class="cursor-pointer text-center text-bold py-2">
                                Click to upload.
                            </label>
                            <x-buttons.primary-button>Select a file</x-buttons.primary-button>
                        </div>
                    </div>

                    <div x-show="showCroppie">
                        <div class="mx-auto"><img src alt x-ref="croppie" class="display-block w-full"></div>
                        <div class="py-2 flex justify-between items-center">
                            <x-buttons.danger-button type="button" x-on:click="clearPreview()">
                                Discard
                            </x-buttons.danger-button>
                            <x-buttons.success-button type="button" x-on:click="saveCroppie()">
                                Save
                            </x-buttons.success-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function initializeCroppie() {
        Alpine.data('croppie', () => ({
            showCroppie: false,
            hasImage: false,
            croppie: {},

            updatePreview() {
                const files = this.$refs.input.files;
                const reader = new FileReader();

                reader.onload = (e) => {
                    this.showCroppie = true;
                    this.bindCroppie(e.target.result);
                };

                reader.readAsDataURL(files[0]);
            },

            initCroppie() {
                if (window.Croppie) {
                    this.croppie = new Croppie(this.$refs.croppie, {
                        viewport: {
                            width: 340,
                            height: 340,
                            type: "circle"
                        },
                        boundary: {
                            width: 340,
                            height: 340
                        },
                        showZoomer: true,
                        enableResize: false
                    });
                } else {
                    setTimeout(() => {
                        this.initCroppie();
                    }, 500);
                }
            },
            clearPreview() {
                this.$refs.input.value = null;
                this.showCroppie = false;
                this.hasImage = false;
            },
            saveCroppie() {
                this.croppie.result({
                        type: "blob",
                        size: "original"
                    })
                    .then(croppedImage => {
                        this.upload(croppedImage);

                        this.showCroppie = false;
                        this.hasImage = true;
                    });
            },
            upload(croppedImage) {
                const formData = new FormData();
                formData.append('avatar', croppedImage);

                fetch("{{ route('profile.avatar.update') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        document.body.dispatchEvent(new CustomEvent('avatarUpdated', {
                            detail: data.url,
                            bubbles: true,
                        }));

                        this.clearPreview();
                    })
                    .catch(error => {
                        // handle error, e.g. show error message
                    });
            },
            bindCroppie(src) {
                setTimeout(() => {
                    //avoid problems with croppie container not being visible when binding
                    this.croppie.bind({
                        url: src
                    });
                }, 200);
            }
        }));
    }

    if (typeof Alpine !== 'undefined') {
        initializeCroppie();
    } else {
        document.addEventListener('alpine:init', () => {
            initializeCroppie();
        });
    }
</script>
