<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Avatar Upload Field with Alpine.js Preview -->
        <div x-data="avatarViewer()">
            <x-input-label for="avatar" :value="__('Foto Profil / Avatar')" />
            
            <div class="mt-2 flex items-center gap-6">
                <!-- Circular Preview Box -->
                <div class="relative w-20 h-20 rounded-full bg-teal-50 dark:bg-gray-700 border-2 border-teal-500/20 dark:border-gray-600 overflow-hidden flex items-center justify-center shadow-inner">
                    <template x-if="imageUrl">
                        <img :src="imageUrl" alt="Avatar Preview" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!imageUrl">
                        <div class="flex flex-col items-center justify-center text-teal-600 dark:text-teal-400">
                            <span class="text-2xl font-bold uppercase">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    </template>
                </div>

                <!-- File Input and Guideline -->
                <div class="flex-1">
                    <input type="file" name="avatar" id="avatar" accept="image/*" @change="fileChosen" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 dark:file:bg-teal-900/30 dark:file:text-teal-400 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1.5">{{ __('Maksimal 1MB (format PNG, JPG, JPEG, WEBP).') }}</p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" readonly/>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Biography Textarea Field -->
        <div>
            <x-input-label for="bio" :value="__('Biodata / Tentang Penulis')" />
            <textarea id="bio" name="bio" rows="4" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm leading-relaxed" placeholder="Tuliskan biodata singkat Anda di sini...">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <!-- AlpineJS Avatar Preview Utility -->
    <script>
        function avatarViewer() {
            return {
                imageUrl: "{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}",
                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src);
                },
                fileToDataUrl(event, callback) {
                    if (!event.target.files.length) return;
                    let file = event.target.files[0],
                        reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = e => callback(e.target.result);
                }
            }
        }
    </script>
</section>
