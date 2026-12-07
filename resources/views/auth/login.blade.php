<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Mile-UPNVJ</h1>
        <p class="text-sm text-gray-500 mt-1">MKWK Integrated Learning Environment UPNVJ</p>
    </div>

    <div class="mb-5 rounded-xl border border-[#eac4d2] bg-[#fff7fa] px-4 py-3 text-left">
            <p class="text-sm font-semibold text-[#8d193c]">Tentang portal ini</p>
            <p class="mt-1 text-sm leading-relaxed text-gray-700">
            MILE-UPNVJ adalah portal kegiatan MKWK UPN Veteran Jakarta.
            Di sini kamu bisa melihat jadwal dan deadline, mengelola dokumen PJBL,
            serta mengajukan izin wawancara atau kegiatan lapangan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-input-error :messages="$errors->get('email')" class="mb-4" />
    
    <a href="{{ route('google.redirect') }}" class="auth-google">
        Masuk dengan akun Google UPNVJ
    </a>
</x-guest-layout>