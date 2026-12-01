<x-guest-layout>
    <h1 class="text-3xl font-extrabold text-emerald-950">Masuk</h1>
    <p class="mt-1 text-sm text-gray-500">Selamat datang kembali.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-2" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember">
            <span class="text-sm text-gray-600">Ingat saya</span>
        </label>

        <x-primary-button class="w-full">Masuk</x-primary-button>

        <p class="text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-700">Daftar</a>
        </p>

        @if (Route::has('password.request'))
            <p class="text-center text-sm">
                <a href="{{ route('password.request') }}" class="text-gray-500 hover:text-gray-800">Lupa kata sandi?</a>
            </p>
        @endif
    </form>
</x-guest-layout>
