<x-guest-layout title="Login | UKM Labbaik">
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Form Heading -->
        <div class="text-center pb-3 border-b border-slate-100 dark:border-slate-800">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white tracking-tight">{{ __('Selamat Datang | Khusus Admin') }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ __('Silakan masuk untuk mengelola portal artikel UKM Labbaik Polije.') }}</p>
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">{{ __('Surel / Email') }}</label>
            <div class="relative rounded-xl shadow-sm">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-slate-950 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm py-3 pl-11" placeholder="admin@labbaik.test">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path>
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Kata Sandi') }}</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 font-bold transition" href="{{ route('password.request') }}">
                        {{ __('Lupa Kata Sandi?') }}
                    </a>
                @endif
            </div>
            <div class="relative rounded-xl shadow-sm">
                <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-slate-950 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm py-3 pl-11" placeholder="••••••••">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-slate-950 border-gray-300 dark:border-gray-700 text-teal-600 shadow-sm focus:ring-teal-500 dark:focus:ring-offset-gray-900" name="remember">
                <span class="ms-2 text-xs font-semibold text-slate-600 dark:text-slate-400">{{ __('Ingat akun saya') }}</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md shadow-teal-900/10 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                {{ __('Masuk Sekarang') }}
            </button>
        </div>
    </form>
</x-guest-layout>
