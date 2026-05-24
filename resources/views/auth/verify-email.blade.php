<x-guest-layout title="Email Verified | UKM Labbaik">
    <!-- Form Heading -->
    <div class="text-center pb-3 border-b border-slate-100 dark:border-slate-800">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white tracking-tight">{{ __('Verifikasi Email Anda') }}</h2>
        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
            {{ __('Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat surel Anda dengan mengklik tautan yang baru saja kami kirimkan ke email Anda.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 p-3 bg-emerald-500/10 dark:bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-xl text-center text-xs font-bold leading-normal">
            {{ __('Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat pendaftaran.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md shadow-teal-900/10 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                {{ __('Kirim Ulang Email Verifikasi') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs text-slate-500 dark:text-slate-450 hover:text-teal-600 dark:hover:text-teal-400 font-bold underline transition">
                {{ __('Keluar / Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
