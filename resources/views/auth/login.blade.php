<x-guest-layout>
    <div class="mb-4 text-center">
        <h1 class="relative -top-4 text-2xl font-bold">
            MKWK Integrated Learning Environment UPNVJ
        </h1>
    </div>

    <div class="mb-5 rounded-xl border border-[#eac4d2] bg-[#fff7fa] px-4 py-3">
        <p class="text-sm font-medium leading-relaxed text-gray-700" style="text-align: justify;">
            MILE-UPNVJ adalah portal kegiatan MKWK UPN Veteran Jakarta.
            Di sini kamu bisa melihat jadwal dan deadline, mengelola dokumen PJBL,
            serta mengajukan izin wawancara atau kegiatan lapangan.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-input-error :messages="$errors->get('email')" class="mb-4" />

    <a href="{{ route('google.redirect') }}" class="auth-google">
        Masuk dengan akun Google UPNVJ
    </a>

    @if (app()->environment('local'))
        <div class="my-5 flex items-center gap-3">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="text-sm text-gray-500">atau masuk dengan akun lokal</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email" name="email" :value="old('email')"
                    required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password"
                    required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500">
                    <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
                </label>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="btn-merah">Masuk</button>
            </div>
        </form>
    @endif
</x-guest-layout>