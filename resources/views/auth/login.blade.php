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
</x-guest-layout>
